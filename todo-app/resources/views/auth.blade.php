<!doctype html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $daftar ? 'Daftar' : 'Login' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="/style.css?v=1">
    <style>
        html[data-theme="dark"] {
            --pico-primary: #fbbf77;
            --pico-primary-hover: #fed7aa;
            --pico-primary-focus: rgba(251,191,119,.3);
            --pico-form-element-background-color: #2a1b10;
            --pico-form-element-border-color: #5c3d22;
            --pico-form-element-active-border-color: #fbbf77;
        }
        body {
            display: flex; align-items: center; justify-content: center;
            padding: 24px 16px; box-sizing: border-box;
            background: radial-gradient(circle at top, #6b4220, #1a0f08 70%) fixed;
        }
        .kartu {
            width: 100%; max-width: 420px; overflow: hidden;
            background: #1c1109; border-radius: 24px;
            box-shadow: 0 24px 60px rgba(0,0,0,.5);
        }
        .kartu img { display: block; width: 100%; aspect-ratio: 16/9; object-fit: cover; }
        .isi { padding: 24px 28px 28px; text-align: center; }
        .isi h1 { font-size: 1.7rem; margin-bottom: 20px; background: none; color: #ffe8cc; }
        .isi h1::first-letter { color: inherit; }
        .isi button {
            width: 100%; border: none; color: #2a1405;
            background: linear-gradient(90deg, #f59e0b, #fdba74);
        }
    </style>
</head>
<body>
<div class="kartu">
    <img src="/login.jpg" alt="Siluet orang menyambut matahari terbit">
    <div class="isi">
        <h1>{{ $daftar ? 'Daftar Akun' : 'Selamat Datang' }}</h1>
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
    </div>
</div>
</body>
</html>
