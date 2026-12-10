<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#F4EBDD">
  <title>Login - Toko Material A</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="login-page">
  <div class="lines" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
  <main class="login-card">
    <header class="login-header">
      <p class="label">Sistem POS &amp; Inventory</p>
      <h1 class="login-title">Toko Material A</h1>
      <p class="login-subtitle">Masuk untuk mengelola penjualan dan stok.</p>
    </header>
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
    <form action="{{ route('login') }}" method="POST">
      @csrf
      <div class="form-group"><label for="username" class="form-label">Username</label><input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus></div>
      <div class="form-group"><label for="password" class="form-label">Password</label><input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
    </form>
  </main>
</body>
</html>
