<?php

use Illuminate\Support\Facades\Route;
// PASTIKAN ANDA SUDAH MEMBUAT FILE AdminController di folder App/Http/Controllers/
use App\Http\Controllers\AdminController;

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

// Rute ROOT ('/') didefinisikan secara terpisah
Route::get('/', function () {
    return view('welcome');
});

// Rute ADMIN ('/admin') sekarang didefinisikan secara terpisah di luar fungsi di atas.
// Ini akan mengarahkan ke metode 'admin' di 'AdminController'.
Route::get('/admin', [AdminController::class, 'admin']);

// Tambahkan rute lain Anda di sini...
