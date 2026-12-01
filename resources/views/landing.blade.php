<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIM PKL - SMKN 1 Gantar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/pkl.css') }}" rel="stylesheet">
  <style>html { scroll-behavior: smooth; } @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }</style>
</head>
<body style="background:#fff">
<header class="lp-nav">
  <div class="inner">
    <a href="#beranda" class="lp-brand">@include('partials.logo') SMKN 1 Gantar</a>
    <nav class="lp-links">
      <a href="#beranda">Beranda</a>
      <a href="#fitur">Fitur</a>
      <a href="#alur">Alur</a>
      <a href="#faq">FAQ</a>
    </nav>
    <a href="{{ route('login') }}" class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Login</a>
  </div>
</header>

<section id="beranda" class="hero-bg lp-hero">
  <div>
    <span class="pill-badge"><i class="bi bi-briefcase-fill"></i> Solusi Manajemen PKL</span>
    <h1>Praktik Kerja Lapangan</h1>
    <p>Aplikasi Manajemen PKL Terintegrasi</p>
    <a href="{{ route('login') }}" class="btn btn-cta">Login Sekarang <i class="bi bi-arrow-right ms-1"></i></a>
  </div>
</section>

<section id="fitur" class="lp-sec">
  <h2>Semua kebutuhan PKL dalam satu aplikasi</h2>
  <p class="lead-s">Dari penempatan siswa sampai laporan akhir, semuanya tercatat dan mudah dicari.</p>
  <div class="fitur-grid">
    <div class="fitur"><div class="ic"><i class="bi bi-journal-text"></i></div><div><h3>Jurnal harian</h3><p>Siswa menulis kegiatan setiap hari selama PKL.</p></div></div>
    <div class="fitur"><div class="ic"><i class="bi bi-cloud-arrow-up"></i></div><div><h3>Unggah laporan</h3><p>Lampirkan laporan atau dokumentasi dalam bentuk PDF, Word, atau gambar.</p></div></div>
    <div class="fitur"><div class="ic"><i class="bi bi-patch-check"></i></div><div><h3>Verifikasi guru</h3><p>Guru pembimbing memeriksa jurnal dan menandainya terverifikasi.</p></div></div>
    <div class="fitur"><div class="ic"><i class="bi bi-buildings"></i></div><div><h3>Data DUDI dan penempatan</h3><p>Admin mengatur tempat PKL, kuota, dan pembimbing tiap siswa.</p></div></div>
  </div>
</section>

<div class="lp-alt">
<section id="alur" class="lp-sec">
  <h2>Alur penggunaan</h2>
  <p class="lead-s">Empat langkah dari awal sampai jurnal disetujui.</p>
  <div class="alur">
    <div><b>1. Admin menyiapkan data</b><span>Siswa, DUDI, dan penempatan.</span></div>
    <div><b>2. Siswa menulis jurnal</b><span>Isi kegiatan dan lampirkan berkas.</span></div>
    <div><b>3. Guru memeriksa</b><span>Membaca jurnal dan mengunduh berkas.</span></div>
    <div><b>4. Jurnal terverifikasi</b><span>Jurnal dikunci dan tidak bisa diubah lagi.</span></div>
  </div>
</section>
</div>

<section id="faq" class="lp-sec faq">
  <h2 class="mb-4">Pertanyaan umum</h2>
  <details><summary>Bagaimana cara mendapat akun?</summary><p>Akun siswa dibuat oleh admin sekolah saat data siswa didaftarkan.</p></details>
  <details><summary>Berkas apa yang boleh diunggah?</summary><p>PDF, DOC, DOCX, JPG, dan PNG dengan ukuran maksimal 5 MB per jurnal.</p></details>
  <details><summary>Apakah jurnal yang sudah diverifikasi bisa diubah?</summary><p>Tidak. Setelah diverifikasi guru, jurnal dan berkasnya dikunci.</p></details>
</section>

<footer class="lp-foot">&copy; {{ date('Y') }} SIM PKL SMKN 1 Gantar</footer>
</body>
</html>
