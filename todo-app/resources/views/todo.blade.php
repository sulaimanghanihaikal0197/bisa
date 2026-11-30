<!doctype html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="/style.css?v=1">
</head>
<body>
<main class="container" style="max-width:600px">
    <form method="POST" action="/logout" style="text-align:right">
        @csrf
        <small>Halo, {{ auth()->user()->name }}</small>
        <button class="secondary" style="width:auto">Logout</button>
    </form>
    <h1>📝 Daftar Tugas</h1>
    <p>Sisa tugas: <strong>{{ \Illuminate\Support\Facades\DB::table('todos')->where('user_id', auth()->id())->where('done', false)->count() }}</strong></p>

    <form method="POST" action="/todos">
        @csrf
        <fieldset role="group">
            <input name="title" placeholder="Mau ngapain hari ini?" maxlength="255" required>
            <input type="date" name="deadline" style="max-width:180px">
            <button>Tambah</button>
        </fieldset>
    </form>

    <p style="display:flex; gap:16px">
        <a href="/">Semua</a>
        <a href="/?filter=belum">Belum</a>
        <a href="/?filter=selesai">Selesai</a>
    </p>

    @forelse ($todos as $todo)
        <article style="display:flex; flex-wrap:wrap; gap:8px; align-items:center">
            <span style="flex:1">
                @if ($todo->done) <s>{{ $todo->title }}</s> @else {{ $todo->title }} @endif
                @if ($todo->deadline)
                    <br><small>📅 {{ \Carbon\Carbon::parse($todo->deadline)->locale('id')->translatedFormat('d M Y') }}
                    @if (! $todo->done && $todo->deadline < now('Asia/Jakarta')->toDateString()) ⚠️ Terlambat @endif
                    </small>
                @endif
            </span>
            <form method="POST" action="/todos/{{ $todo->id }}" style="margin:0">
                @csrf @method('PATCH')
                <button>{{ $todo->done ? '↩️' : '✅' }}</button>
            </form>
            <form method="POST" action="/todos/{{ $todo->id }}" style="margin:0">
                @csrf @method('DELETE')
                <button class="secondary" onclick="return confirm('Hapus tugas ini?')">🗑️</button>
            </form>
            <details style="flex-basis:100%; margin:0">
                <summary>✏️ Edit</summary>
                <form method="POST" action="/todos/{{ $todo->id }}" style="margin:0">
                    @csrf @method('PUT')
                    <fieldset role="group" style="margin:0">
                        <input name="title" value="{{ $todo->title }}" maxlength="255" required>
                        <input type="date" name="deadline" value="{{ $todo->deadline }}" style="max-width:180px">
                        <button>Simpan</button>
                    </fieldset>
                </form>
            </details>
        </article>
    @empty
        <p>Belum ada tugas.</p>
    @endforelse
</main>
</body>
</html>
