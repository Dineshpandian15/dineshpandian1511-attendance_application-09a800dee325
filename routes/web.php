<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__ . '/auth.php';

Route::get('/home', function () {
    return view('home');
})->middleware('auth')->name('home');

Route::resource('attendance', AttendanceController::class)->middleware(['auth', 'role:user']);
Route::resource('attendance', AttendanceController::class)->middleware(['auth', 'role:admin'])->except('create', 'edit', 'delete');
Route::resource('users', UserController::class)->middleware(['auth', 'role:admin']);
Route::get('approve/{id}', [AttendanceController::class, 'approveStatus'])->name("approve")->middleware('role:admin');
