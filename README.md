# KOMIKVERSE — Sistem Informasi Perpustakaan Komik (CodeIgniter 4)

**KOMIKVERSE** adalah aplikasi web sistem informasi perpustakaan khusus koleksi buku komik (adaptasi dari tema **LIBRARYKU**) yang dibangun menggunakan **CodeIgniter 4**, **Bootstrap 5**, **Chart.js**, dan **MySQL** untuk memenuhi tugas **Final Project Web Framework (Project Based Learning)**.

## Deploy Website
http://kom1kverse.infinityfreeapp.com/dashboard

## Fitur Utama
- **Front End Katalog Publik Interaktif**: Panel navigasi kiri *auto-expand* saat hover (gaya Chrome) dengan tombol pin, carousel **Hot Comics**, pencarian judul/penulis/penerbit, filter cepat (*Hot Only*, *Stok Tersedia*, *Rilis 2026*, genre), **Komik Acak** (`/katalog/random`), pengurutan, switch tampilan **Grid / List**, serta 39 koleksi komik ber-cover asli.
- **Authentication & Role Authorization (3 Peran)**: Login, Registrasi Anggota, Logout, proteksi CSRF, serta pembatasan hak akses (`admin`, `petugas`, `anggota`) melalui `AuthFilter` dan `RoleFilter`.
- **Pengajuan Peminjaman Mandiri & Verifikasi Khusus Petugas**: Anggota mengajukan peminjaman langsung dari halaman detail komik (status `menunggu`), sedangkan verifikasi (**Setujui / Tolak**) dikunci khusus untuk peran `petugas` (bukan `admin`).
- **Dashboard Analitik Dual Chart**: Quick Actions sesuai peran, 4 kartu KPI, 2 grafik Chart.js (Bar distribusi komik per genre & Doughnut status transaksi), galeri mini *Hot Comics Unggulan*, pantauan stok terendah, dan transaksi terbaru.
- **CRUD Lengkap & Validasi Server-Side**: Kelola Data Komik (termasuk upload cover ke `public/uploads/covers/`, toggle 1-klik *Hot Comic*, dan opsi *+ Tambah Genre Baru* langsung di form), Genre Komik, dan Data Anggota (khusus Admin).
- **Transaksi Peminjaman & Pengembalian Otomatis**: Pengurangan dan pengembalian `stok_tersedia` otomatis serta perhitungan denda keterlambatan (Rp 2.000/hari).
- **Laporan & Cetak**: Filter laporan peminjaman berdasarkan periode tanggal dan 5 status (`menunggu`, `dipinjam`, `terlambat`, `dikembalikan`, `ditolak`), dilengkapi tampilan cetak.

## Struktur Folder Pengumpulan
```
FINAL_PROJECT_WEB_FRAMEWORK/
├── 01_SOURCE_CODE/
│   └── aplikasi-web/        # Source code CodeIgniter 4 lengkap
├── 02_DATABASE/
│   ├── database.sql         # Skema 6 tabel MySQL + data awal komik
│   └── ERD.png              # Diagram ERD 6 tabel berelasi
├── 03_DOKUMENTASI/
│   ├── UseCase.png          # Use Case Diagram
│   ├── ActivityDiagram.png  # Activity Diagram Peminjaman & Pengembalian
│   └── Screenshot/          # Preview antarmuka aplikasi
├── 04_LAPORAN/
│   └── Laporan_Final_Project.pdf  # Laporan lengkap BAB I–VI
├── 05_VIDEO_DEMO/
│   └── Panduan_Rekam_Video_Demo.md # Panduan rekam Video_Demo.mp4 (5–10 menit)
└── README.md
```

## Cara Instalasi & Menjalankan Aplikasi
1. Pastikan **PHP >= 8.1**, **Composer**, dan **MySQL** (via XAMPP / Laragon) sudah terpasang.
2. Buka folder `01_SOURCE_CODE/aplikasi-web/` di terminal, lalu jalankan:
   ```bash
   composer install
   ```
3. Salin file `env` menjadi `.env`, lalu sesuaikan kredensial MySQL (`database.default.database = komikverse_db`).
4. Buat database `komikverse_db` di phpMyAdmin/MySQL, lalu impor file `02_DATABASE/database.sql` (atau jalankan `php spark migrate && php spark db:seed KomikverseSeeder`).
5. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
6. Akses di browser: `http://localhost:8080`

## Akun Demo (dari `database.sql`)
| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@komikverse.id` | `password123` |
| Petugas | `petugas@komikverse.id` | `password123` |
| Anggota | `raka@komikverse.id` | `password123` |
