<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\RecipientsController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SignatureController;
use Illuminate\Support\Facades\Route;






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
    if (Auth::check()) {
        return redirect()->route('user.dashboard');
    }
    return view('index');
})->name('index');

Route::get('/test-pdf', function () {
    $pdf = PDF::loadHTML('<h1>Test PDF</h1>');
    return $pdf->download('test.pdf');
});

// Authenticataion Routes
Route::post('/register', [RegisterController::class, 'register'])->name('user.register');
Route::post('/login', [LoginController::class, 'login'])->name('user.login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
// Auth::routes();
Route::prefix('user')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('user.dashboard');

});
    Route::post('/testing', [SignatureController::class, 'handleRequest'])->name('handleRequest');
     Route::post('/getsig', [SignatureController::class, 'getsig'])->name('getsig');
     Route::post('/saveyped-signature', [SignatureController::class, 'savetyped'])->name('save.signature');
     Route::post('/delete-image', [SignatureController::class , 'deleteImage'])->name('delete-image');
    Route::post('image-delete', [SignatureController::class , 'imageDelete'])->name('image-delete');
    Route::get('edit/{id}' , [SignatureController::class, 'edit'])->name('document.edit');

    Route::get('document' , [DocumentController::class , 'index'])->name('document.index');
    Route::get('document-view/{id}' , [DocumentController::class , 'view'])->name('document.view');
    Route::get('document/download/{id}', [DocumentController::class , 'download'])->name('document.download');
    Route::get('document/soft-delete/{id}', [DocumentController::class , 'softDelete'])->name('document.soft-delete');
    Route::get('document/delete/{id}', [DocumentController::class , 'delete'])->name('document.delete');
    Route::get('trash' , [DocumentController::class, 'trash'])->name('trash');
    Route::get('restore/{id}' , [DocumentController::class, 'restore'])->name('document.restore');
    Route::get('template' , [DocumentController::class, 'template'])->name('template');
        Route::post('document/duplicate', [DocumentController::class , 'duplicate'])->name('document.duplicate');
        Route::post('document/update-folder', [DocumentController::class , 'updateFolder'])->name('document.update-folder');

        Route::resource('folders', FolderController::class);
        Route::post('documents/folder/{id}', [FolderController:: class , 'folderUpdate'])->name('documents.folder.update');

        Route::get('account' , [AccountController::class , 'account'])->name('account');
        Route::post('account-update' , [AccountController::class , 'accountUpdate'])->name('account.update');
        Route::post('/password/update', [AccountController::class, 'passwordUpdate'])->name('password.update');
Route::prefix('document')->group(function () {
    Route::get('/add-signature', [HomeController::class, 'signaturepage'])->name('add.signature');
        Route::get('/self-signature', [HomeController::class, 'selfsignaturepage'])->name('self.signature');


    Route::get('document-update/{id}' , [RecipientsController::class , 'view'])->name('document.update');
    Route::post('/documents/{id}/update', [RecipientsController::class , 'update'])->name('update-document');
});

});


//Socail Login
Route::get('/auth/{provider}/redirect',[ProviderController::class , 'redirect']);
Route::get('/auth/{provider}/callback-url',[ProviderController::class , 'callback']);


