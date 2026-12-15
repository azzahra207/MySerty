<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PengaturanController;


Route::get('/logout', 'App\Http\Controllers\Auth\LoginController@logout')->name('logout');
Auth::routes(['verify' => true]);

Route::get('/', [BerandaController::class, 'index'])->name('home');
Route::get('/home', [BerandaController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [BerandaController::class, 'dashboard'])
        ->name('dashboard')->middleware('verified');

    // Organisasi
    Route::post('/organisasi/join', [OrganisasiController::class, 'join'])->name('organisasi.join')->middleware('throttle:5,1');
    Route::post('/organisasi/keluar/{idOrg}/{idUser}', [OrganisasiController::class, 'keluar'])->name('organisasi.keluar');
    Route::post('/organisasi/ubah_role/{id}', [OrganisasiController::class, 'ubah_role'])->name('organisasi.ubah.role');
    Route::get('/organisasi/member', [OrganisasiController::class, 'member'])->name('organisasi.member');
    Route::resource('organisasi', OrganisasiController::class)->except('show');

    Route::get('/sertifikat/template', [SertifikatController::class, 'index'])->name('sertifikat.template');
    Route::post('sertifikat/{sertifikat}/import', [SertifikatController::class, 'import'])->name('sertifikat.import');
    Route::get('sertifikat/{sertifikat}/template-import', [SertifikatController::class, 'templateImport'])->name('sertifikat.template-import');
    Route::resource('sertifikat', SertifikatController::class)->except('show');
    Route::get('sertifikat/penerima', [SertifikatController::class, 'penerima'])->name('sertifikat.penerima');
    Route::post('/sertifikat/{sertifikat}/send-email', [SertifikatController::class, 'sendEmail'])->name('sertifikat.send-email');

    Route::get('/sertifikat/{sertifikat}/export-data', [App\Http\Controllers\EksporController::class, 'exportData'])->name('sertifikat.export-data');
    Route::put('/sertifikat/penerima/{id}',[App\Http\Controllers\SertifikatController::class,'updatePenerima'])->name('sertifikat.update-penerima');

    Route::delete('/penerima/destroy/{id}',[App\Http\Controllers\SertifikatController::class, 'destroy_penerima'])->name('penerima.destroy');
    Route::delete('/hapus-akun', [App\Http\Controllers\UserController::class, 'destroy'])->name('account.destroy');
    
    Route::get('/pengaturan/', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
    Route::delete('/pengaturan/foto', [PengaturanController::class, 'hapusFoto'])->name('pengaturan.foto.hapus');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
    });


    
Route::post('/telegram/webhook', [App\Http\Controllers\TelegramBotController::class, 'webhook']);
Route::post('/send-feedback', [App\Http\Controllers\TelegramBotController::class, 'handleFeedback']);

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::view('/sertifikat/generate', 'sertifikat.generate');
Route::view('/users', 'users.index');

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('optimize:clear');
    return "✅ Cache cleared successfully!";
});