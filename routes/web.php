<?php

use App\Http\Controllers\DayaController;
use App\Http\Controllers\DayapelangganController;
use App\Http\Controllers\GardudistribusiController;
use App\Http\Controllers\GiController;
use App\Http\Controllers\JenispekerjaanController;
use App\Http\Controllers\JenispengadaanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KhsController;
use App\Http\Controllers\KontrakController;
use App\Http\Controllers\PelaksanaController;
use App\Http\Controllers\PenyambunganController;
use App\Http\Controllers\PenyulangController;
use App\Http\Controllers\PrkController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SubjenispekerjaanController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TrafogiController;
use App\Http\Controllers\UidController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::get('/', fn (): RedirectResponse => redirect()->route(auth()->check() ? 'home' : 'login'));

Route::view('/home', 'home')->middleware('auth')->name('home');

Route::resource('tarifs', TarifController::class)->except('show')->middleware('auth');

Route::resource('dayas', DayaController::class)->except('show')->middleware('auth');

Route::resource('dayapelanggans', DayapelangganController::class)->except('show')->middleware('auth');

Route::resource('programs', ProgramController::class)->except('show')->middleware('auth');

Route::resource('prks', PrkController::class)->except('show')->middleware('auth');

Route::resource('pelaksanas', PelaksanaController::class)->except('show')->middleware('auth');

Route::resource('khs', KhsController::class)->parameters(['khs' => 'khs'])->except('show')->middleware('auth');

Route::resource('kontraks', KontrakController::class)->except('show')->middleware('auth');

Route::resource('uids', UidController::class)->except('show')->middleware('auth');

Route::resource('units', UnitController::class)->except('show')->middleware('auth');

Route::resource('gis', GiController::class)->except('show')->middleware('auth');

Route::resource('trafogis', TrafogiController::class)->except('show')->middleware('auth');

Route::resource('penyulangs', PenyulangController::class)->except('show')->middleware('auth');

Route::resource('gardudistribusis', GardudistribusiController::class)->except('show')->middleware('auth');

Route::resource('jenispengadaans', JenispengadaanController::class)->except('show')->middleware('auth');

Route::resource('satuans', SatuanController::class)->except('show')->middleware('auth');

Route::resource('kategoris', KategoriController::class)->except('show')->middleware('auth');

Route::resource('penyambungans', PenyambunganController::class)->except('show')->middleware('auth');

Route::resource('jenispekerjaans', JenispekerjaanController::class)->except('show')->middleware('auth');

Route::resource('subjenispekerjaans', SubjenispekerjaanController::class)->except('show')->middleware('auth');

Route::middleware(['auth:web', RoleMiddleware::using(User::ADMIN_ROLE, 'web')])->group(function (): void {
    Route::resource('users', UserController::class)->except('show');
    Route::resource('roles', RoleController::class)->except('show');
});
