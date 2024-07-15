<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SignatureController;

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
    return view('index');
});


// Authenticataion Routes
Route::post('/register', [RegisterController::class, 'register'])->name('user.register');
Route::post('/login', [LoginController::class, 'login'])->name('user.login');

// Auth::routes();
Route::prefix('user')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('user.dashboard');

});
    Route::post('/testing', [SignatureController::class, 'handleRequest'])->name('handleRequest');
     Route::post('/getsig', [SignatureController::class, 'getsig'])->name('getsig');
     Route::post('/saveyped-signature', [SignatureController::class, 'savetyped'])->name('save.signature');
     Route::post('/delete-image', [SignatureController::class , 'deleteImage'])->name('delete-image');
    Route::post('image-delete', [SignatureController::class , 'imageDelete'])->name('image-delete');
Route::prefix('document')->group(function () {
    Route::get('/add-signature', [HomeController::class, 'signaturepage'])->name('add.signature');
});
