# Sipespek - Alur Kerja Lengkap dari Awal hingga Surat Jadi

**Tanggal:** 2026-12-01  
**Versi:** 1.0  
**Tujuan:** Memahami alur menyelenggaranya pelayanan surat dari sisi user hingga admin/Kades, serta involvensi database.

---

## 👤 1. Onboarding & Registrasi (User Baru)

### A. Warga Daftar Mandiri (Register)
1. Akses halaman **Register** (`/register`)
2. Isi form:
   - **NIK** (16 digit, unik, harus sesuai data buku Dusun Weli)
   - **Username** (nama lengkap tanpa spasi, huruf kecil, misal: `maksimusnaujang`)
   - **Password** (awal: `warga123`, akan di-change-password setelah login)
   - **Nama Lengkap**, **No. HP**, **Alamat**
3. Sistem membuat akun warga baru + NIK di tabel `users` dan `penduduk`
4. Setelah registrasi, user langsung bisa login

### B. Admin/Kades (Sudah Ada Akun)
- Akun `admin` (`admin` / `admin123`) dan `kades` (`kades` / `kades123`) sudah terbuat pada instalasi
- Login langsung tanpa register

---

## 🔐 2. Proses Login

1. Akses halaman **Login** (`/login`)
2. Masukkan **username** dan **password**
3. Sistem akan:
   - Validasi username/password di database `users` (case-insensitive pada username)
   - Cek status `is_active` (jika 0 = akun dinonaktifkan)
   - Jika password masih `warga123`, `admin123`, atau `kades123`:
     - Tandai `password_is_default: true` di payload JWT
     - Muncul **banner peringatan** di UI: "Anda masih memakai password awal. Ganti sekarang."
   - Generate **JWT token** dengan payload termasuk `password_is_default`
4. Redirect ke dashboard sesuai role:
   - `warga` → `/warga/dashboard`
   - `admin` → `/admin/dashboard`
   - `kades` → `/kades/dashboard`

---

## 📋 3. Cek Kelayakan Mengajukan Surat (Warga)

Sebelum user mengajukan surat, mereka bisa cek kelayakannya di halaman **Cek Syarat** (`/warga/ajukan` atau melalui menu validasi).

### A. Data yang Dikeluarkan Sistem
Sistem mengambil data dari tabel `users` (NIK, username, role) dan `penduduk` (tempat_lahir, tanggal_lahir, jenis_kelamin, no_kk, status_perkawinan, pendidikan, dll).

### B. Syarat Dasar Universal (untuk SEMUA jenis surat)
Sistem mengevaluasi dua syarat utama:

| Syarat | Logika Pemeriksaan |
|--------|-------------------|
| **Usia ≥ 17 TAU sudah/pernah menikah** | - Jika `tanggal_lahir` NULL → **TIDAK ELIGIBLE**, pesan: "Tanggal lahir belum tercatat. Hubungi petugas desa."<br>- Jika ada tanggal lahir:<br>  - Hitung usia (`diff days/months years`)</br>  - Jika usia < 17 **dan** status_perkawinan BELUM kawin → **TIDAK ELIGIBLE**<br>  - Jika usia ≥ 17 **atau** status_perkawinan sudah kawin → **ELIGIBLE** |
| **Memiliki KK (No. KK tidak kosong)** | - Jika `no_kk` di tabel `penduduk` NULL → **TIDAK ELIGIBLE**, pesan: "Warga harus tercatat dalam administrasi kependudukan desa."<br>- Jika ada no_kk → **ELIGIBLE** (syarat kedua) |

### C. Output dari Cek Syarat
Sistem mengirim balik JSON berisi:
```json
{
  "eligible": true/false,
  "alasan": ["daftar alasan"],
  "data_penduduk": { ... data lengkap ... },
  "kode_surat": "KTP|KK|DOMISILI",
  "syarat_umum": { ... detail persyaratan per jenis surat ... }
}
```

---

## 📝 4. Ajukan Surat (Warga)

1. User memilih **jenis surat** (Pengantar KTP, KK, atau Domisili)
2. Isi **keperluan** (optional)
3. Sistem membuat **nomor permohonan unik** (otomatis, misal: `470/UJI/2026`)
4. User **unggah berkas persyaratan** (foto KTP, KK, ktp, dst.) melalui endpoint `POST /permohonan`
   - Validasi ukuran file (< 2MB)
   - Validasi tipe (JPG, PNG, PDF)
   - Simpan metadata ke tabel `berkas_permohonan`
5. Status permohonan awal: **`pending`** (menunggu verifikasi admin)

### Data yang Tersimpan
- `permohonan_surat`: id, nomor_permohonan, user_id, jenis_surat_id, keperluan, status, timestamps
- `berkas_permohonan`: id, permohonan_id, nama_persyaratan, original_filename, file_path, file_type, file_size

---

## ✅ 5. Verifikasi Admin (Admin Desa)

Admin login dan mengakses daftar permohonan menunggu verifikasi.

### A. Lihat Daftar Permohonan
- API `GET /permohonan?status=pending` menampilkan semua permohonan menunggu

### B. Verifikasi Satu-satu
Admin klik **Verifikasi** pada satu permohonan:
1. Sistem ambil detail permohonan + data penduduk berdasarkan NIK user
2. Admin beri **catatan** (optional) dan memilih aksi:
   - **Setujui** → status jadi `diverifikasi_admin`
   - **Tolak** → harus memasukkan **alasan penolakan**, status jadi `ditolak_admin`
3. Data disimpan ke:
   - `permohonan_surat`: status, catatan_admin, diverifikasi_oleh (id admin)
4. Pesan balik: "Berkas terverifikasi. Permohonan diteruskan ke Kepala Desa" atau "Permohonan ditolak. Warga akan diberitahu alasan penolakan."

---

## 🖋️ 6. Persetujuan Kades (Kepala Desa)

Setelah admin verifikasi, permohonan dikirim ke Kades untuk persetujuan akhir.

### A. Lihat Permohonan yang Diverifikasi
- Kades login, lihat daftar status `diverifikasi_admin`

### B. Setujui atau Tolak
Kades klik **Approve** / **Reject**:
1. **Jika Setujui:**
   - Sistem generate **nomor surat resmi** urut (misal: `470/UJI/2026`)
   - Status jadi `disetujui_kades`
   - Catat `tanggal_persetujuan` dan `disetujui_oleh` (id Kades)
   - Generate PDF surat via endpoint `GET /cetak/{id}`
2. **Jika Tolak:**
   - Masukkan **alasan penolakan**
   - Status jadi `ditolak_kades`
   - Hapus `nomor_surat_resmi` dan `tanggal_persetujuan`

### C. Generate PDF Surat
- Kades (atau admin) request `GET /cetak/{id}`
- Proses di `CetakSuratController`:
  1. Ambil data permohonais, user, dan tabel `penduduk` (via LEFT JOIN `users` + `penduduk` pada NIK)
  2. **Build HTML template** surat (gunakan Dompdf)
  3. **Isi field-data** dari database, termasuk:
     - Nama pemohon (dari `users.nama_lengkap`)
     - NIK (dari `users.nik` atau `penduduk.nik`)
     - No. KK (dari `penduduk.no_kk`, akan menampilkan `-` jika NULL)
     - TTL (dari `penduduk.tempat_lahir`, `penduduk.tanggal_lahir`; jika tanggal_lahir NULL → tampil "-")
     - Jenis kelamin (L/P, jika NULL → "-")
     - Agama, pekerjaan, status perkawinan, rt_rw, dusun, alamat
     - Nama Kades yang menayang
     - QR Code verifikasi (jika ada konfigurasi)
  4. Load ke Dompdf, render sebagai PDF, stream ke user sebagai `Surat_..._.pdf`

---

## 📄 7. User Mengunduh Surat Sudah Jadi

1. User login, lihat status permohonan `"disetujui_kades"`
2. Klik **Cetak/Unduh Surat**
3. Sistem request `GET /cetak/{id}` dengan token auth
4. Browser menampilkan/mendownload file PDF
5. (Opsional) QR code di PDF bisa discan untuk verifikasi ke database

### Contoh Konten PDF Surat KTP
```
SURAT PENGANTAR KTP ELEKTRONIK
DESA WANGKAR WELI - KAB. MANGGARAI TIMUR - NTT

Yang Bawah Ini:
Nama          : [NAMA PEMOHON]
NIK           : [NIK PEMOHON]
TTL           : [TEMPAT], [TANGGAL LAHIR]
Jenis Kelamin : [LAKI-LAKI/PEREMPUAN]
Agama         : [AGAMA]
Pekerjaan     : [PEKERJAAN]
Alamat        : [ALAMAT LENGKAP]
RT/RW         : [XX/XXX]
No. KK        : [NO KK]

Yang Surat Ini Diberikan Kepada:
Untuk Tujuan : [KEPERLUAN, misal: Pendirian Rekening dll]

Ditetapkan pada: [TANGGAL CETAK]

Kepala Desa Wangkar Weli
[NAMA KADES], S.Pd
```

---

## 🗄️ 8. Struktur Database Utama (Ringkasan)

| Tabel | Fungsi Utama | Kolom Penting |
|-------|--------------|---------------|
| `users` | Akun login semua role | id, nik (UNIQUE), username (UNIQUE), password, role, is_active |
| `penduduk` | Data kependudukan 446 warga | id, nik (UNIQUE, BISA NULL), no_kk (BISA NULL), nama, tempat_lahir, tanggal_lahir, jenis_kelamin, pendidikan, jenis_bantuan, keterangan, catatan_impor |
| `permohonan_surat` | Tiket permohonan surat | id, nomor_permohonan (UNIQUE), user_id, jenis_surat_id, status, nomor_surat_resmi, tanggal_persetujuan, disetujui_oleh |
| `berkas_permohonan` | Meta berkas unggah | id, permohonan_id, nama_persyaratan, original_filename, file_path, file_type, file_size |
| `jenis_surat` | Daftar jenis surat | id, nama_surat, kode_surat, persyaratan (JSON) |
| `users` + `penduduk` (via NIK) | Hook untuk ambil data lengkap saat cetak surat | LEFT JOIN pada NIK |

### Alur Data Utama (Visual)
```
User Register
     ↓
NIK di simpan ke users + penduduk
     ↓
Login → Cek Syarat (cek usia + no_kk dari penduduk)
     ↓
Ajukan Surat (POST /permohonan) + unggah berkas
     ↓
Admin Verifikasi (PUT /permohonan/{id}/verifikasi) → status diverifikasi_admin
     ↓
Kades Approve/Reject (PUT /permohonan/{id}/approve) → status disetujui_kades/ditolak_kades
     ↓
Generate PDF (GET /cetak/{id}) dari data JOIN 3 tabel
     ↓
User Unduh PDF
```

---

## 🔄 9. Perbaikan & Update Data (Opsional)

### A. Warga Ganti Password
- Menu **Ganti Password** (`/ganti-password`)
- Isi: password lama, password baru, konfirmasi
- Jika lama benar → hash baru disimpan, `password_is_default` jadi `false`
- Login kembali dengan password baru

### B. Admin/Tambah Data Penduduk
- Admin/menu **Data Penduduk** menambah/suai data
- Form mendukung field NULL (NIK/KK/tanggal bisa kosong)
- Data disimpan, `catatan_impor` mencatat sumber & alasan

### C. Laporan Data Perlu Diperbaiki
- Lihat `database/laporan_verifikasi_penduduk.md`
- 91 NIK NULL, 207 No. KK NULL, 89 tanggal lahir NULL, 15 jenis kelamin NULL
- 19 kepala keluarga tanpa akun (NIK tidak valid/ganda)
- Data ini tetap `NULL`, **tidak boleh dikarang**

---

## ⚠️ Catatan Pentuh Throughout Alur

1. **Data sumber utama:** Semua data datang dari `buku_data_penduduk_dusun_weli.md` (446 orang, 135 rumah tangga).
2. **NULL Handling:** NIK/KK/tanggal lahir yang kosong/tidak valid disimpan `NULL`, **tidak boleh diacak-acak**.
3. **Password Awal:** Semua akun warga pakai `warga123` awal, wajib diganti lewat menu.
4. **Kredensial Demo:** Sudah dihapus dari login page; hanya akun nyata yang berlaku.
5. **PDF Generated:** Menggunakan data nyata dari DB; jika field NULL → tampil `-` (dihandle di `CetakSuratController.php` dan `buildSuratHtml`).

---

## 📞 Kontak & Referensi

- **Repo GitHub:** `https://github.com/Fachryi/Sipespek`
- **Laporan Verifikasi Data:** `database/laporan_verifikasi_penduduk.md`
- **Daftar Akun Awal:** `database/private/akun_kepala_keluarga.csv` (tidak di-commit)
- **Sumber Data Pokok:** `buku_data_penduduk_dusun_weli.md` (135 hh, 446 orang)

---
*Document ini dibuat untuk dokumentasi alur kerja Sistem Informasi Pelayanan Surat Pengantar Kependudukan Berbasis Website (SIPESPEK) untuk Desa Wangkar Weli.*