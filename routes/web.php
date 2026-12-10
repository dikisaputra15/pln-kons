<?php

use App\Http\Controllers\DayaController;
use App\Http\Controllers\DayapelangganController;
use App\Http\Controllers\GardudistribusiController;
use App\Http\Controllers\GiController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\JenispekerjaanController;
use App\Http\Controllers\JenispengadaanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeluarmasukmaterialController;
use App\Http\Controllers\KhsController;
use App\Http\Controllers\KontrakController;
use App\Http\Controllers\KontrakmaterialController;
use App\Http\Controllers\ListrabController;
use App\Http\Controllers\ListtemplateController;
use App\Http\Controllers\PelaksanaController;
use App\Http\Controllers\PenyambunganController;
use App\Http\Controllers\PenyulangController;
use App\Http\Controllers\PrkController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RabController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\StokmaterialController;
use App\Http\Controllers\SubjenispekerjaanController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TemplateController;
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

Route::resource('jenis', JenisController::class)->parameters(['jenis' => 'jenis'])->except('show')->middleware('auth');

Route::resource('penyambungans', PenyambunganController::class)->except('show')->middleware('auth');

Route::resource('jenispekerjaans', JenispekerjaanController::class)->except('show')->middleware('auth');

Route::resource('subjenispekerjaans', SubjenispekerjaanController::class)->except('show')->middleware('auth');

Route::resource('listtemplates', ListtemplateController::class)->except('show')->middleware('auth');

Route::resource('items', ItemController::class)->except('show')->middleware('auth');

Route::resource('templates', TemplateController::class)->except('show')->middleware('auth');

Route::middleware('auth')->group(function (): void {
    Route::get('listrabs/{listrab}/pdf/{field}', [ListrabController::class, 'download'])->name('listrabs.pdf');
    Route::resource('listrabs', ListrabController::class);
    Route::resource('rabs', RabController::class);
    Route::resource('stokmaterials', StokmaterialController::class)->except('show');
    Route::resource('kontrakmaterials', KontrakmaterialController::class)->except('show');
    Route::resource('keluarmasukmaterials', KeluarmasukmaterialController::class)->except('show');
});

Route::middleware(['auth:web', RoleMiddleware::using(User::ADMIN_ROLE, 'web')])->group(function (): void {
    Route::resource('users', UserController::class)->except('show');
    Route::resource('roles', RoleController::class)->except('show');
});
