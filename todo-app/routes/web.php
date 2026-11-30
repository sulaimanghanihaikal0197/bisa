<?php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth', ['daftar' => false]))->name('login');
    Route::get('/register', fn () => view('auth', ['daftar' => true]));

    Route::post('/login', function (Request $request) {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->away('/');
    })->middleware('throttle:5,1');

    Route::post('/register', function (Request $request) {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = User::create($data);
        // tugas lama menjadi milik akun pertama
        if (User::count() === 1) {
            DB::table('todos')->whereNull('user_id')->update(['user_id' => $user->id]);
        }
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->away('/');
    });
});

Route::middleware('auth')->group(function () {
    $rules = ['title' => 'required|max:255', 'deadline' => 'nullable|date'];
    $mine = fn () => DB::table('todos')->where('user_id', Auth::id());

    Route::get('/', function (Request $request) use ($mine) {
        $filter = $request->query('filter');
        $query = $mine()->orderByDesc('id');
        if (in_array($filter, ['belum', 'selesai'])) {
            $query->where('done', $filter === 'selesai');
        }
        return view('todo', ['todos' => $query->get()]);
    });

    Route::post('/todos', function (Request $request) use ($rules) {
        DB::table('todos')->insert($request->validate($rules) + ['user_id' => Auth::id()]);
        return redirect()->away('/');
    });

    Route::put('/todos/{id}', function (Request $request, int $id) use ($rules, $mine) {
        $mine()->where('id', $id)->update($request->validate($rules));
        return redirect()->away('/');
    });

    Route::patch('/todos/{id}', function (int $id) use ($mine) {
        $todo = $mine()->where('id', $id);
        $todo->update(['done' => ! $todo->value('done')]);
        return redirect()->away('/');
    });

    Route::delete('/todos/{id}', function (int $id) use ($mine) {
        $mine()->where('id', $id)->delete();
        return redirect()->away('/');
    });

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->away('/login');
    });
});
