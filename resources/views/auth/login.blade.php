<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - SIM PKL</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/pkl.css') }}" rel="stylesheet">
</head>
<body>
<div class="hero-bg login-page">
  <div class="w-100" style="max-width:410px">
    <div class="login-box">
      @include('partials.logo')
      <h2>Masuk ke SIM PKL</h2>
      <p class="text-muted text-center mb-4">SMKN 1 Gantar</p>
      @if(session('peringatan'))
        <div class="alert alert-warning py-2 small">{{ session('peringatan') }}</div>
      @endif
      <form method="POST" action="{{ route('login') }}">
        @csrf
        @include('partials.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
        @include('partials.input', ['name' => 'password', 'label' => 'Password', 'type' => 'password'])
        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary w-100 py-2">Masuk</button>
      </form>
    </div>
    <a href="{{ url('/') }}" class="login-back"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
  </div>
</div>
</body>
</html>
