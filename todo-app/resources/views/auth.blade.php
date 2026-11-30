<!doctype html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $daftar ? 'Daftar' : 'Login' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="/style.css?v=1">
</head>
<body>
<main class="container" style="max-width:420px">
    <h1>{{ $daftar ? 'Daftar Akun' : 'Login' }}</h1>
    @foreach ($errors->all() as $error)
        <p>⚠️ {{ $error }}</p>
    @endforeach
    <form method="POST" action="{{ $daftar ? '/register' : '/login' }}">
        @csrf
        @if ($daftar)
            <input name="name" placeholder="Nama" value="{{ old('name') }}" required>
        @endif
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>
        @if ($daftar)
            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
        @endif
        <button>{{ $daftar ? 'Daftar' : 'Masuk' }}</button>
    </form>
    @if ($daftar)
        <a href="/login">Sudah punya akun? Login</a>
    @else
        <a href="/register">Belum punya akun? Daftar</a>
    @endif
</main>
</body>
</html>
