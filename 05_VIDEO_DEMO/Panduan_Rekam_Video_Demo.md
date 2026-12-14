# Panduan Pembuatan Video Demo Aplikasi (`Video_Demo.mp4`)

Sesuai ketentuan pengumpulan Final Project Web Framework, letakkan file rekaman layar Anda dengan nama **`Video_Demo.mp4`** (durasi 5–10 menit) di dalam folder `05_VIDEO_DEMO/` ini.

## Rundown Demo yang Disarankan (Total ~7 Menit)

1. **Pembukaan & Perkenalan (0:00 – 0:45)**
   - Sebutkan nama, NIM, dan judul proyek: **KOMIKVERSE — Sistem Informasi Perpustakaan Komik berbasis CodeIgniter 4**.
   - Jelaskan singkat konsep aplikasi (adaptasi tema *LibraryKu* khusus koleksi buku komik).
2. **Demo Front End Publik & Panel Kiri Auto-Expand (0:45 – 2:00)**
   - Buka `http://localhost:8080/katalog`.
   - Arahkan kursor ke panel kiri agar otomatis melebar (tunjukkan juga tombol Pin).
   - Tunjukkan carousel **Hot Comics**, pencarian komik, filter genre (Marvel Comics, DC Comics, Image Comics, Mad Cave, IDW, Dark Horse, dll.), chip filter (*Hot Only*, *Stok Tersedia*, *Rilis 2026*), **Komik Acak**, dan switch mode **Grid / List**.
3. **Demo Pengajuan Peminjaman oleh Anggota (2:00 – 3:00)**
   - Login sebagai Anggota (`raka@komikverse.id` / `password123`).
   - Buka detail salah satu komik dan kirim **Ajukan Peminjaman** (tunjukkan status `menunggu` di **Riwayat Pinjam** dan stok belum berkurang).
4. **Demo Verifikasi Khusus Petugas & Pembatasan Admin (3:00 – 4:45)**
   - Login sebagai Admin (`admin@komikverse.id`) → buka menu **Peminjaman** dan tunjukkan Admin **tidak** memiliki tombol Setujui/Tolak (tertulis *Khusus Petugas*).
   - Tunjukkan Dashboard Admin (4 KPI, 2 grafik Chart.js Bar & Doughnut, *Hot Comics Unggulan*, *Pantauan Stok Terendah*), CRUD Data Komik (termasuk toggle *Hot* & opsi *+ Tambah Genre Baru*), serta Data Anggota.
5. **Demo Verifikasi Petugas, Pengembalian & Laporan (4:45 – 6:30)**
   - Login sebagai Petugas (`petugas@komikverse.id`) → buka **Peminjaman** → klik **Setujui** pada pengajuan anggota dan tunjukkan stok otomatis berkurang (tunjukkan juga fitur **Tolak** dengan alasan).
   - Proses pengembalian komik dan tunjukkan perhitungan denda otomatis (Rp 2.000/hari) serta pemulihan stok.
   - Buka menu **Laporan**, filter tanggal & status, lalu klik **Cetak**.
6. **Penutup (6:30 – 7:00)**
   - Ringkas fitur utama dan tutup presentasi.
