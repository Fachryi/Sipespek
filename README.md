# SIPESPEK - Desa Wangkar Weli

**Sistem Informasi Pelayanan Surat Pengantar Kependudukan Berbasis Website**

Aplikasi pelayanan surat pengantar kependudukan digital terintegrasi untuk Desa Wangkar Weli, Manggarai Timur, Nusa Tenggara Timur.

---

## 📌 Fitur Utama

- **Pelayanan 3 Jenis Surat**:
  - Surat Pengantar KTP
  - Surat Pengantar Kartu Keluarga (KK)
  - Surat Keterangan Domisili
- **Tracking Permohonan**: Warga dapat melacak status permohonan secara real-time via kode unik / NIK.
- **Admin Dashboard**: Manajemen data penduduk, verifikasi berkas permohonan, dan monitoring status.
- **Kades Approval**: Tanda tangan / persetujuan surat secara digital dan generate dokumen surat (PDF) dengan QR Code verifikasi.
- **Laporan & Statistik**: Rekapitulasi permohonan surat per periode dengan grafik interaktif.

---

## 🛠️ Tech Stack

- **Frontend**: React 19 + TypeScript + Vite + Tailwind CSS v4 + Lucide Icons + Recharts
- **Backend**: Native PHP (OOP Modular, PDO MySQL, RESTful API JSON) + Dompdf
- **Database**: MySQL (MariaDB) via XAMPP

---

## 📁 Struktur Direktori

```text
sipespek/
├── backend/            # REST API (PHP Native)
│   ├── config/         # Konfigurasi Database & CORS
│   ├── controllers/    # Handler endpoint API
│   ├── helpers/        # PDF Generator & Response Helper
│   ├── middleware/     # Auth & Role Middleware
│   ├── uploads/        # Direktori berkas persyaratan warga
│   └── index.php       # Entry router API
├── database/
│   ├── schema.sql                     # Skema database (DDL)
│   ├── seed_penduduk_asli.sql         # 446 data penduduk Dusun Weli
│   ├── seed_akun_kepala_keluarga.sql  # 116 akun kepala keluarga
│   ├── laporan_verifikasi_penduduk.md # Daftar data yang perlu dilengkapi
│   └── private/                       # Daftar akun & password awal (tidak di-commit)
└── frontend/           # Aplikasi React Vite
    ├── src/
    │   ├── components/ # Komponen UI & Layout
    │   ├── context/    # Auth context & state
    │   ├── pages/      # Halaman Warga, Admin, & Kades
    │   ├── services/   # Axios API client
    │   └── types/      # TypeScript interfaces
    └── vite.config.ts
```

---

## 🚀 Panduan Instalasi & Menjalankan

### 1. Prasyarat
- XAMPP (Apache & MySQL)
- Node.js (v18+) & npm
- Composer (untuk dependensi backend)

### 2. Setup Database
1. Buka XAMPP Control Panel dan nyalakan **Apache** & **MySQL**.
2. Buat database baru bernama `sipespek_db` di phpMyAdmin (`http://localhost/phpmyadmin`).
3. Import file `database/schema.sql` ke dalam database `sipespek_db`.
4. Import data asli secara berurutan:
   - `database/seed_penduduk_asli.sql` (446 penduduk Dusun Weli)
   - `database/seed_akun_kepala_keluarga.sql` (116 akun kepala keluarga)

> **Penting:** data penduduk berasal dari buku data Dusun Weli. Nilai NIK, No. KK,
> atau tanggal lahir yang kosong/tidak valid sengaja disimpan `NULL` dan dicatat di
> kolom `catatan_impor`. Jangan mengarang data — lengkapi melalui menu Data Penduduk
> setelah diverifikasi petugas. Daftar data yang perlu diperbaiki ada di
> `database/laporan_verifikasi_penduduk.md`.
>
> Pada instalasi baru, backend akan otomatis membuat skema dan menjalankan kedua
> seed tersebut saat database masih kosong. Pada database yang sudah berisi data,
> seed tidak dijalankan ulang agar koreksi petugas tidak tertimpa.

### 3. Setup Backend
1. Pastikan folder project berada di `htdocs/sipespek`.
2. Masuk ke folder backend:
   ```bash
   cd backend
   composer install
   ```
3. Backend REST API dapat diakses di: `http://localhost/sipespek/backend/`

### 4. Setup Frontend
1. Buka terminal baru dan masuk ke folder frontend:
   ```bash
   cd frontend
   npm install
   npm run dev
   ```
2. Buka browser di `http://localhost:5173`.

---

## 🔑 Akun Awal

| Role | Username | Password |
|---|---|---|
| **Administrator** | `admin` | `admin123` |
| **Kepala Desa (Kades)** | `kades` | `kades123` |
| **Warga (kepala keluarga)** | Nama lengkap tanpa spasi/tanda baca, huruf kecil | `warga123` |

- Akun warga hanya dibuat untuk kepala keluarga dengan NIK 16 digit yang valid dan unik.
  Jika username bentrok, ditambahkan angka di belakangnya (mis. `nama2`).
  Daftar lengkap username ada di `database/private/akun_kepala_keluarga.csv`
  (tidak di-commit ke git).
- Kepala keluarga yang belum memiliki akun tercatat di
  `database/laporan_verifikasi_penduduk.md` dan dapat ditambahkan setelah NIK-nya dilengkapi.
- Semua pengguna disarankan mengganti password awal melalui menu **Ganti Password**.
  Banner peringatan akan muncul selama akun masih memakai password awal.
- Segera ganti password `admin` dan `kades` sebelum aplikasi dipakai di lingkungan nyata.

---

## 📄 Lisensi
Sistem ini dikembangkan khusus untuk Kantor Desa Wangkar Weli.
