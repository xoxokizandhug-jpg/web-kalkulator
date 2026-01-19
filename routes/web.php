<?php

use App\Http\Controllers\TodoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('calculator');
})->name('calculator.form');

Route::post('/', function (Request $request) {
    $validated = $request->validate([
        'a' => ['required', 'numeric'],
        'b' => ['required', 'numeric'],
        'op' => ['required', 'in:+,-,*,/'],
    ]);

    $a = (float) $validated['a'];
    $b = (float) $validated['b'];
    $op = $validated['op'];

    if ($op === '/' && $b == 0.0) {
        return back()->withInput()->with('error', 'Tidak boleh membagi dengan nol.');
    }

    $result = null;

    if ($op === '+') {
        $result = $a + $b;
    } elseif ($op === '-') {
        $result = $a - $b;
    } elseif ($op === '*') {
        $result = $a * $b;
    } elseif ($op === '/') {
        $result = $a / $b;
    }

    return back()
        ->withInput()
        ->with('result', $result)
        ->with('op_symbol', $op);
});

Route::get('/todolist', [TodoController::class, 'index'])->name('todolist.index');
Route::post('/todolist', [TodoController::class, 'store'])->name('todolist.store');
Route::put('/todolist/{todo}', [TodoController::class, 'update'])->name('todolist.update');
Route::delete('/todolist/{todo}', [TodoController::class, 'destroy'])->name('todolist.destroy');
Route::patch('/todolist/{todo}/toggle', [TodoController::class, 'toggle'])->name('todolist.toggle');



