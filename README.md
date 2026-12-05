# LSPD Handbook & Portal (Website Clone)

Replika website [ucup-meletup.site](https://ucup-meletup.site/index.php?page=dashboard) dengan arsitektur PHP dan **SQLite Database** (tanpa MySQL/MariaDB).

---

## 🚀 Fitur Utama
1. **Identik 100% Visual & Navigasi**:
   - Sidebar navigasi lengkap dengan 4 kategori (Main Menu, Information, Tools & Reports, Administrator).
   - Skema warna Slate Dark Theme (`#0f172a`, `#1e293b`, `#0b1120`, aksen `#f59e0b`).
   - Responsif untuk desktop & mobile dengan off-canvas drawer toggle.
2. **Semua Halaman Konten Aktif**:
   - `dashboard`: Hero badge LSPD, teks sumpah dinas, YouTube & original handbook buttons, profil Lieutenant Ucup Meletup, dan widget Duty Tips.
   - `basic`: Visi misi, Chain of Command (CoC), SOP umum, dan divisi LSPD.
   - `roster`: Daftar 292 personel aktif dikelompokkan berdasarkan rank.
   - `rules`: Aturan robbery, syarat sandera, penggunaan spike strip, dan Use of Force.
   - `penalcode`: Daftar 245+ pasal pidana interaktif dengan kotak pencarian instan (Live Search).
   - `incident`: Panduan pasal cepat berdasarkan jenis kasus kriminal.
   - `tencode`: Tabel lengkap Ten Code (10-1 s/d 10-99) dan Situation Response Codes (Code 0 s/d Code 99).
   - `promosi`: Kualifikasi dan syarat kenaikan pangkat tiap jenjang.
   - `ic_recommendation`: Deployment guide Incident Commander level 1 - level 4.
   - `prosedur_taktis`: Taktik perhentian kendaraan berisiko tinggi dan breaching.
   - `proses_hukum`: Teks baku Miranda Rights (ID & EN), batas penahanan, bukti.
   - `court_verdict`: Diagram alur proses persidangan tersangka yang mengaku tidak bersalah.
   - `weapon`: Katalog persenjataan resmi Kelas 1, 2, dan 3.
   - `report`: Patrol Report Generator interaktif dengan output BBCode otomatis & Live Preview.
3. **Admin Panel & Database SQLite**:
   - Menggunakan database **SQLite** (`database/lspd.db`) — **tanpa perlu menginstal MySQL**.
   - Password terenkripsi dengan aman menggunakan `password_hash()` BCRYPT.
   - Fitur Admin: Manajemen akun admin (tambah/hapus) dan ganti password.

---

## 🔑 Kredensial Login Admin Default
- **Halaman Login**: `login.php` atau `admin.php`
- **Username**: `admin`
- **Password**: `admin123`

---

## 💻 Cara Menjalankan Website Secara Lokal

Anda hanya membutuhkan PHP (versi 7.4+ atau 8.x) terinstal:

```bash
# Masuk ke folder proyek
cd C:\Users\PC\.gemini\antigravity\scratch\lspd-handbook

# Jalankan server bawaan PHP
php -S localhost:8000
```

Buka browser Anda dan akses:
👉 **http://localhost:8000**
