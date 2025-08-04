<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('users', [App\Http\Controllers\UserController::class, 'index'])->name('users');
Route::get('users-data', [App\Http\Controllers\UserController::class, 'data'])->name('users-data');
Route::get('user-get/{id}', [App\Http\Controllers\UserController::class, 'getUser'])->name('user-get');
Route::post('user-store', [App\Http\Controllers\UserController::class, 'store'])->name('user-store');
Route::put('user-update/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('user-update');
Route::post('user-delete', [App\Http\Controllers\UserController::class, 'destroy'])->name('user-delete');
