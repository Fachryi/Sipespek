# Sipespek - Deploy Production Guide

**Project:** SIPESPEK - Desa Wangkar Weli  
**Target URL:** `sipespek-production.up.railway.app`  
**Last Updated:** 2026-12-01  
**Author:** Fachry  

---

## 📚 Project Overview

SIPESPEK (Sistem Informasi Pelayanan Surat Pengantar Kependudukan Berbasis Website) adalah aplikasi pelayanan surat kependudukan digital untuk Desa Wangkar Weli, Kabupaten Manggarai Timur, Nusa Tenggara Timur.

**Fitur Utama:**
- Pelayanan 3 jenis surat: KTP, KK, Domisili
- Tracking permohonan real-time via NIK
- Admin Dashboard: manajemen data penduduk & verifikasi berkas
- Kades Approval: tanda tangan digital & generate PDF dengan QR Code
- Laporan & Statistik: grafik interaktif per periode

**Tech Stack:**
- **Frontend:** React 19 + TypeScript + Vite + Tailwind CSS v4 + Lucide Icons + Recharts
- **Backend:** Native PHP (OOP Modular, PDO MySQL, RESTful API JSON) + Dompdf
- **Database:** MySQL (MariaDB) via XAMPP / Railway

---

## 🚀 Deploy ke Railway (Step-by-Step)

### Prasyarat
- Akun GitHub terhubung dengan Railway
- Repo sudah push ke GitHub: `https://github.com/Fachryi/Sipespek.git`

### Step 1: Buat Proyek Baru di Railway
1. Buka [railway.app](https://railway.app) dan login
2. Klik **New Project** → **Deploy from GitHub**
3. Hubungkan akun GitHub dan pilih repo `Sipespek`
4. Railway akan otomatis mendeteksi `package.json` (frontend) dan `index.php` (backend)

### Step 2: Konfigurasi MySQL Database
1. Di dashboard proyek, klik **Add New Service**
2. Pilih **MySQL**
3. Railway akan memberikan kredensial otomatis:
   - `RAILWAY_MYSQL_HOST`
   - `RAILWAY_MYSQL_PORT`
   - `RAILWAY_MYSQL_DATABASE`
   - `RAILWAY_MYSQL_USER`
   - `RAILWAY_MYSQL_PASSWORD`

### Step 3: Set Environment Variables
Di tab **Variables** proyek Railway, tambahkan variabel berikut:

```env
# Database (diisi otomatis oleh Railway)
MYSQLHOST=${RAILWAY_MYSQL_HOST}
MYSQLPORT=${RAILWAY_MYSQL_PORT}
MYSQLDATABASE=${RAILWAY_MYSQL_DATABASE}
MYSQLUSER=${RAILWAY_MYSQL_USER}
MYSQLPASSWORD=${RAILWAY_MYSQL_PASSWORD}

# Opsional: backend URL untuk frontend
VITE_BACKEND_URL=https://sipespek-production.up.railway.app
```

### Step 4: Jalankan Migrasi & Seed (Satu Kali)
Karena database Railway baru, perlu impor skema dan data secara manual setelah deploy.

**Opsi A: Via Terminal Railway**
1. Buka **Terminal** di dashboard Railway
2. Jalankan perintah berurutan:

```bash
# 1. Buat database dan impor schema
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sipespek_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Import skema + seed penduduk
mysql -u root sipespek_db < database/schema.sql
mysql -u root sipespek_db < database/seed_penduduk_asli.sql
mysql -u root sipespek_db < database/seed_akun_kepala_keluarga.sql

# 3. Atur auto-increment
mysql -u root sipespek_db -e "ALTER TABLE penduduk AUTO_INCREMENT=447; ALTER TABLE users AUTO_INCREMENT=127;"
```

**Opsi B: Tambahkan script composer**
Tambahkan di `backend/composer.json`:

```json
{
  "scripts": {
    "deploy:migrate": [
      "mysql -u root -e \"CREATE DATABASE IF NOT EXISTS sipespek_db...\"",
      "mysql -u root sipespek_db < database/schema.sql",
      "mysql -u root sipespek_db < database/seed_penduduk_asli.sql",
      "mysql -u root sipespek_db < database/seed_akun_kepala_keluarga.sql"
    ]
  }
}
```

Lalu jalankan di terminal Railway: `composer run deploy:migrate`

### Step 5: Deploy
1. Klik **Deploy** di dashboard Railway
2. Tunggu proses:
   - `npm install` + `npm run build` (frontend Vite)
   - `composer install` (backend PHP)
3. Selesai, Railway akan memberikan URL akses (default: `https://sipespek-production.up.railway.app`)

### Step 6: Uji Coba Awal
- Buka URL dan cek halaman login
- Login sebagai `kades / kades123` atau `admin / admin123`
- Lihat banner peringatan "Anda masih memakai password awal"
- Coba fitur ganti password melalui menu

---

## 📁 Struktur File Penting

### Database (`database/`)
| File | Deskripsi |
|------|-----------|
| `schema.sql` | Skema DDL table (dihapus seeding data) |
| `seed_penduduk_asli.sql` | 446 data penduduk Dusun Weli (dari buku data) |
| `seed_akun_kepala_keluarga.sql` | 116 akun warga dengan password `warga123` |
| `laporan_verifikasi_penduduk.md` | Daftar data yang perlu dilengkapi petugas |
| `private/akun_kepala_keluarga.csv` | Daftar username & password awal (di-`.gitignore`) |

### Backend (`backend/`)
- `config/database.php` - PDO singleton, seed otomatis hanya sekali (kode kosong)
- `controllers/AuthController.php` - login, profile, change-password
- `controllers/PendudukController.php` - CRUD nullable, validasi NIK/KK
- `controllers/PermohonanController.php` - cek syarat NULL-safe

### Frontend (`frontend/`)
- `src/types/index.ts` - TypeScript interfaces (menambahkan `pendidikan`, `jenis_bantuan`, `keterangan`, `catatan_impor`)
- `src/pages/admin/PendudukPage.tsx` - form tambah/edit dengan kolom baru
- `src/pages/auth/ChangePasswordPage.tsx` - halaman ganti password
- `src/components/DashboardLayout.tsx` - menu dropdown + banner peringatan password

### `.gitignore` Penting
```gitignore
# Data privat (AWAL)
database/private/
```
- Menyembunyikan CSV akun password dari repo publik

---

## 🔐 Akun Login

| Role | Username | Password | Catatan |
|------|----------|----------|---------|
| **Administrator** | `admin` | `admin123` | Password awal, wajib diganti |
| **Kepala Desa (Kades)** | `kades` | `kades123` | Password awal, wajib diganti |
| **Warga (kepala keluarga)** | Nama lengkap tanpa spasi, huruf kecil | `warga123` | Hanya untuk kepala keluarga punya NIK 16 digit valid |
| **Register** | Daftar mandiri | - | Melalui menu Register |

**Catatan:** Semua pengguna akan mendapatkan banner peringatan "Anda masih memakai password awal" hingga mengganti password.

---

## 🛠️ Troubleshooting

### Masih muncul error 500 saat cek syarat surat
- Pastikan backend sudah diperbarui dengan penanganan `NULL` tanggal lahir (sudah dilakukan di `PermohonanController.php`)

### Data penduduk tidak muncul
- Cek apakah seed sudah diimport: `SELECT COUNT(*) FROM penduduk;`
- Harusnya 446 baris

### Tidak bisa upload berkas
- Pastikan Railway menyediakan writable directory untuk `backend/uploads/`
- Atur variabel `UPLOAD_DIR` jika butuh path khusus

### Password awal tidak terdeteksi
- Pastikan role di database sesuai: `admin`, `kades`, `warga`
- Hash password sudah diasimpan dengan bcrypt cost-12

---

## 📦 Perintah Cepat (Railway CLI)

```bash
# 1. Login
railway login

# 2. Init project
railway init

# 3. Tambahkan MySQL
railway add mysql

# 4. Deploy
railway up

# 5. Migrasi database (di terminal)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sipespek_db..."
mysql -u root sipespek_db < database/schema.sql
mysql -u root sipespek_db < database/seed_penduduk_asli.sql
mysql -u root sipespek_db < database/seed_akun_kepala_keluarga.sql
```

---

## 📞 Kontak & Bantuan

- **Repo GitHub:** `https://github.com/Fachryi/Sipespek`
- **Masalah umum:** Cek `laporan_verifikasi_penduduk.md` untuk data yang perlu diperbaiki
- **Fitur belum selesai:** 19 kepala keluarga tanpa akun (tercatat di laporan), bisa ditambahkan setelah NIK dilengkapi

---
*File ini dibuat otomatis dari catatan eksekusi pengembangan Sipespek di tanggal 2026-12-01.*