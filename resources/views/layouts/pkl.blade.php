<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('judul', 'SIM PKL') - SIM PKL SMKN 1 Gantar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/pkl.css') }}" rel="stylesheet">
</head>
<body>
@php
  $user = auth()->user();
  $namaPeran = ['admin' => 'Administrator', 'guru' => 'Guru pembimbing', 'siswa' => 'Siswa'][$user->role] ?? $user->role;
@endphp
<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ route('dashboard') }}">
      @include('partials.logo')
      <span><span class="brand-name d-block">SIM PKL</span><span class="brand-sub">SMKN 1 Gantar</span></span>
    </a>
    <nav class="nav-menu">
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
      @if($user->role === 'admin')
        <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Siswa</a>
        <a href="{{ route('dudi.index') }}" class="{{ request()->routeIs('dudi.*') ? 'active' : '' }}"><i class="bi bi-buildings"></i> DUDI</a>
      @endif
      @if(in_array($user->role, ['admin', 'siswa']))
        @php $menunggu = $user->role === 'admin' ? \App\Models\Pengajuan::where('status', 'menunggu')->count() : 0; @endphp
        <a href="{{ route('pengajuan.index') }}" class="{{ request()->routeIs('pengajuan.*') ? 'active' : '' }}"><i class="bi bi-send-check"></i> Pengajuan @if($menunggu)<span class="nav-count">{{ $menunggu }}</span>@endif</a>
      @endif
      @if(in_array($user->role, ['admin', 'guru']))
        <a href="{{ route('penempatan.index') }}" class="{{ request()->routeIs('penempatan.*') ? 'active' : '' }}"><i class="bi bi-signpost-split"></i> Penempatan</a>
      @endif
      <a href="{{ route('jurnal.index') }}" class="{{ request()->routeIs('jurnal.*') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Jurnal</a>
    </nav>
    <div class="user-box">
      <div class="user-name">{{ $user->name }}</div>
      <div class="user-role">{{ $namaPeran }}</div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-logout"><i class="bi bi-box-arrow-right"></i> Keluar</button>
      </form>
    </div>
  </aside>
  <div class="scrim" id="scrim"></div>

  <div class="main">
    <div class="topbar">
      <button type="button" id="menuBtn" aria-label="Buka menu"><i class="bi bi-list"></i></button>
      <strong class="brand-name">SIM PKL</strong>
    </div>
    <main class="content">
      @if(session('sukses'))
        <div class="alert alert-flash d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i> {{ session('sukses') }}</div>
      @endif
      @if(session('peringatan'))
        <div class="alert alert-warning d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('peringatan') }}</div>
      @endif
      <div class="page-head">
        <div>
          <h1>@yield('judul')</h1>
          @hasSection('subjudul')<p>@yield('subjudul')</p>@endif
        </div>
        <div>@yield('aksi')</div>
      </div>
      @yield('content')
    </main>
  </div>
</div>
<script>
  const sb = document.getElementById('sidebar'), sc = document.getElementById('scrim');
  const toggle = (open) => { sb.classList.toggle('open', open); sc.classList.toggle('show', open); };
  document.getElementById('menuBtn').addEventListener('click', () => toggle(true));
  sc.addEventListener('click', () => toggle(false));
</script>
</body>
</html>
