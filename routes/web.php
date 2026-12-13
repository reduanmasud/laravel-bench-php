<?php

use App\Http\Controllers\TodoCompletionController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Home')->name('home');

Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
Route::post('/todos/{todo}/completion', [TodoCompletionController::class, 'store'])->name('todos.completion.store');
Route::delete('/todos/{todo}/completion', [TodoCompletionController::class, 'destroy'])->name('todos.completion.destroy');
