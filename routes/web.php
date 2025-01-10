<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Login;
use App\Http\Controllers\User;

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
    return view('pages.main.index');
})->name('index');
Route::get('/job', [HomeController::class, 'list'])->name('job');
Route::get('/detail', [HomeController::class, 'detail'])->name('job/detail');

// login
Route::get('/login', [Login::class, 'index'])->name('login');
Route::post('/login', [Login::class, 'authenticate']);
Route::get('/register', [Login::class, 'create'])->name('register');
Route::post('/registerAccount', [User::class, 'register']);
Route::post('/logout', [Login::class, 'logout'])->name('logout');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/user', [Login::class, 'index'])->name('user.index');
});

Route::post('/index', [Login::class, 'authenticate']);
