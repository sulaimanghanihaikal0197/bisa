<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

$rules = ['title' => 'required|max:255', 'deadline' => 'nullable|date'];

Route::get('/', function (Request $request) {
    $filter = $request->query('filter');
    $query = DB::table('todos')->orderByDesc('id');
    if (in_array($filter, ['belum', 'selesai'])) {
        $query->where('done', $filter === 'selesai');
    }
    return view('todo', ['todos' => $query->get()]);
});

Route::post('/todos', function (Request $request) use ($rules) {
    DB::table('todos')->insert($request->validate($rules));
    return redirect()->away('/');
});

Route::put('/todos/{id}', function (Request $request, int $id) use ($rules) {
    DB::table('todos')->where('id', $id)->update($request->validate($rules));
    return redirect()->away('/');
});

Route::patch('/todos/{id}', function (int $id) {
    $todo = DB::table('todos')->where('id', $id);
    $todo->update(['done' => ! $todo->value('done')]);
    return redirect()->away('/');
});

Route::delete('/todos/{id}', function (int $id) {
    DB::table('todos')->where('id', $id)->delete();
    return redirect()->away('/');
});
