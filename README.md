# SIM PKL SMKN 1 Gantar

Aplikasi web pengelolaan Praktik Kerja Lapangan (PKL): data siswa, DUDI (Dunia Usaha dan Dunia Industri), penempatan siswa, dan jurnal harian PKL dengan verifikasi guru pembimbing.

## Fitur utama
- Login/logout dengan 3 peran: **admin**, **guru**, **siswa** (autentikasi Laravel, tanpa starter kit)
- Siswa dapat mengunggah berkas laporan (PDF/DOC/DOCX/JPG/PNG, maks. 5 MB) pada jurnal; berkas disimpan privat dan hanya bisa diunduh pemilik, guru pembimbing, dan admin
- Pengajuan PKL: siswa memilih DUDI dari daftar sekolah (ada penanda rekomendasi, sisa kuota, dan pencarian) atau mengusulkan DUDI sendiri; admin menyetujui (otomatis membuat penempatan, dan DUDI baru untuk usulan sendiri) atau menolak dengan catatan. Persetujuan memakai database transaction dan pengecekan kuota ulang
- CRUD Siswa (otomatis membuat akun login siswa), CRUD DUDI, CRUD Penempatan (validasi kuota DUDI), CRUD Jurnal
- Guru/admin memverifikasi jurnal; jurnal terverifikasi tidak bisa diubah siswa
- Pembatasan akses dengan middleware `role` + pengecekan kepemilikan data
- Validasi form, proteksi CSRF, dashboard ringkasan

## Teknologi
Laravel 12, PHP 8.2+, MySQL, Blade, Bootstrap 5 + Bootstrap Icons (CDN), CSS kustom di `public/css/pkl.css`

## Cara menjalankan
1. `composer install`
2. `cp .env.example .env` (Windows: `copy .env.example .env`), sesuaikan `DB_USERNAME` dan `DB_PASSWORD` MySQL
3. Buat database kosong: `CREATE DATABASE sim_pkl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan serve` lalu buka http://127.0.0.1:8000

Logo sekolah (opsional): simpan sebagai `public/img/logo.png`.

## Akun contoh (hasil seeder, password semuanya `password`)
| Peran | Email |
|---|---|
| Admin | admin@smkn1gantar.test |
| Guru | guru@smkn1gantar.test |
| Siswa | siswa1@smkn1gantar.test |

## Struktur database
`users` (+kolom role) - `siswa` - `dudi` - `penempatan` (siswa, dudi, guru) - `pengajuan` (siswa, dudi, diproses_oleh) - `jurnal` (penempatan, + kolom berkas).
Skema referensi: `database/sim_pkl_skema.sql`.

## Anggota kelompok
- Muhammad Rigan M.P (10124074)
- Muhammad Bilal (10124060)