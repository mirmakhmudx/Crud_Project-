<?php

use App\Http\Controllers\EditUserController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');

Route::get('users/{id}/edit', [EditUserController::class, 'editPage'])->name('users.edit');
Route::post('users/{id}/update', [EditUserController::class, 'editPost'])->name('users.update');
Route::delete('users/{id}/delete', [UserController::class, 'destroy'])->name('users.destroy');