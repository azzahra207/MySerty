<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AjuanCutiKampusController;
use App\Http\Controllers\AjuanCutiSemesterController;
use App\Http\Controllers\AjuanExtendController;
use App\Http\Controllers\AjuanMandiriController;
use App\Http\Controllers\AjuanUrgentController;
use App\Http\Controllers\AjuanTanggalKembaliController;
use App\Http\Controllers\DashboardMahasiswaController;
use App\Http\Controllers\DashboardPengasuhController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardSuperAdminController;
use App\Http\Controllers\DashboardPengelolaController;
use App\Http\Controllers\DashboardFrontdeskController;
use App\Http\Controllers\DashboardOccupancyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\FrontdeskController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PengasuhController;
use App\Http\Controllers\PengelolaController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\VillageController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengasuhMahasiswaController;
use Illuminate\Support\Facades\Route;

Route::put('/ajuan/{type}/{id}/tanggal-kembali', [AjuanTanggalKembaliController::class, 'update'])
    ->middleware(['auth', 'role:pengasuh'])
    ->name('ajuan.tanggal-kembali.update');

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = auth()->user()->role ?? null;
    if ($role === 'superadmin') {
        return redirect()->route('dashboard.superadmin');
    }

    if ($role === 'admin') {
        return redirect()->route('dashboard.admin');
    }

    if ($role === 'mahasiswa') {
        return redirect()->route('dashboard.mahasiswa');
    }

    if ($role === 'pengasuh') {
        return redirect()->route('dashboard.pengasuh');
    }

    if ($role === 'pengelola') {
        return redirect()->route('dashboard.pengelola');
    }

    if ($role === 'frontdesk') {
        return redirect()->route('dashboard.frontdesk');
    }

    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    // Redirect berdasarkan role
    $role = auth()->user()?->role;
    if ($role === 'mahasiswa') {
        return redirect()->route('dashboard.mahasiswa');
    }
    if ($role === 'pengasuh') {
        return redirect()->route('dashboard.pengasuh');
    }
    if ($role === 'admin') {
        return redirect()->route('dashboard.admin');
    }
    if ($role === 'superadmin') {
        return redirect()->route('dashboard.superadmin');
    }
    if ($role === 'pengelola') {
        return redirect()->route('dashboard.pengelola');
    }
    if ($role === 'frontdesk') {
        return redirect()->route('dashboard.frontdesk');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Role-specific dashboards
Route::get('/dashboard/admin', [DashboardAdminController::class, 'index'])
    ->middleware(['auth', 'role:admin,superadmin,pengelola,frontdesk'])
    ->name('dashboard.admin');
Route::get('/dashboard/admin/chart-data', [DashboardAdminController::class, 'chartData'])
    ->middleware(['auth', 'role:admin,superadmin,pengelola,frontdesk'])
    ->name('dashboard.admin.chart-data');
// Mark an active cuti as 'keluar' (finished)
Route::post('/dashboard/admin/keluar-cuti', [DashboardAdminController::class, 'keluarCuti'])
    ->middleware(['auth', 'role:admin,superadmin,pengelola,frontdesk,pengasuh'])
    ->name('dashboard.admin.keluar-cuti');

Route::post('/dashboard/admin/masuk-cuti', [DashboardAdminController::class, 'masukCuti'])
    ->middleware(['auth', 'role:admin,superadmin,pengelola,frontdesk,pengasuh'])
    ->name('dashboard.admin.masuk-cuti');

Route::get('/dashboard/superadmin', [DashboardAdminController::class, 'index'])
    ->middleware(['auth', 'role:superadmin'])
    ->name('dashboard.superadmin');

Route::get('/dashboard/pengelola', [DashboardAdminController::class, 'index'])
    ->middleware(['auth', 'role:pengelola'])
    ->name('dashboard.pengelola');

Route::get('/dashboard/frontdesk', [DashboardAdminController::class, 'index'])
    ->middleware(['auth', 'role:frontdesk'])
    ->name('dashboard.frontdesk');

Route::middleware(['auth', 'role:pengelola,frontdesk,pengasuh,admin,superadmin'])
    ->prefix('dashboard/keberadaan')
    ->name('dashboard.occupancy.')
    ->group(function () {
        Route::get('/mahasiswa-asrama/export', [DashboardOccupancyController::class, 'exportDorm'])
            ->name('dorm.export');
        Route::get('/mahasiswa-izin/export', [DashboardOccupancyController::class, 'exportLeave'])
            ->name('leave.export');
        Route::get('/{status}', [DashboardOccupancyController::class, 'index'])
            ->whereIn('status', ['asrama', 'izin'])
            ->name('index');
    });

// Mahasiswa Dashboard
Route::get('/dashboard/mahasiswa', [DashboardMahasiswaController::class, 'index'])
    ->middleware(['auth', 'role:mahasiswa'])
    ->name('dashboard.mahasiswa');

Route::get('/dashboard/mahasiswa/chart-data', [DashboardMahasiswaController::class, 'chartData'])
    ->middleware(['auth', 'role:mahasiswa'])
    ->name('dashboard.mahasiswa.chart-data');

// Pengasuh Dashboard
Route::get('/dashboard/pengasuh', [DashboardPengasuhController::class, 'index'])
    ->middleware(['auth', 'role:pengasuh'])
    ->name('dashboard.pengasuh');

Route::get('/dashboard/pengasuh/chart-data', [DashboardPengasuhController::class, 'chartData'])
    ->middleware(['auth', 'role:pengasuh'])
    ->name('dashboard.pengasuh.chart-data');

Route::post('/dashboard/pengasuh/masuk-cuti', [DashboardPengasuhController::class, 'masukCuti'])
    ->middleware(['auth', 'role:pengasuh'])
    ->name('dashboard.pengasuh.masuk-cuti');

Route::get('/dashboard/pengasuh/mahasiswa-asuh', [DashboardPengasuhController::class, 'mahasiswaAsuh'])
    ->middleware(['auth', 'role:pengasuh'])
    ->name('dashboard.pengasuh.mahasiswa-asuh');

Route::get('/dashboard/pengasuh/mahasiswa-asuh/export', [DashboardPengasuhController::class, 'exportMahasiswaAsuh'])
    ->middleware(['auth', 'role:pengasuh'])
    ->name('dashboard.pengasuh.mahasiswa-asuh.export');

//wilayah routes (restricted to `admin` and `superadmin`)
Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    // Province Routes
    Route::prefix('provinces')->name('provinces.')->group(function () {
        Route::get('/', [ProvinceController::class, 'index'])->name('index');
        Route::post('/', [ProvinceController::class, 'store'])->name('store');
        Route::get('/{id}/get', [ProvinceController::class, 'getProvince'])->name('get');
        Route::put('/{id}', [ProvinceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProvinceController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [ProvinceController::class, 'export'])->name('export');
        Route::post('/import/excel', [ProvinceController::class, 'import'])->name('import');
        Route::get('/download/template', [ProvinceController::class, 'downloadTemplate'])->name('download.template');
    });

    // City Routes
    Route::prefix('cities')->name('cities.')->group(function () {
        Route::get('/', [CityController::class, 'index'])->name('index');
        Route::post('/', [CityController::class, 'store'])->name('store');
        Route::get('/{id}/get', [CityController::class, 'getCity'])->name('get');
        Route::put('/{id}', [CityController::class, 'update'])->name('update');
        Route::delete('/{id}', [CityController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [CityController::class, 'export'])->name('export');
        Route::post('/import/excel', [CityController::class, 'import'])->name('import');
        Route::get('/download/template', [CityController::class, 'downloadTemplate'])->name('download.template');
    });

    // District Routes
    Route::prefix('districts')->name('districts.')->group(function () {
        Route::get('/', [DistrictController::class, 'index'])->name('index');
        Route::post('/', [DistrictController::class, 'store'])->name('store');
        Route::get('/{id}/get', [DistrictController::class, 'getDistrict'])->name('get');
        Route::put('/{id}', [DistrictController::class, 'update'])->name('update');
        Route::delete('/{id}', [DistrictController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [DistrictController::class, 'export'])->name('export');
        Route::post('/import/excel', [DistrictController::class, 'import'])->name('import');
        Route::get('/download/template', [DistrictController::class, 'downloadTemplate'])->name('download.template');
    });

    // Village Routes
    Route::prefix('villages')->name('villages.')->group(function () {
        Route::get('/', [VillageController::class, 'index'])->name('index');
        Route::post('/', [VillageController::class, 'store'])->name('store');
        Route::get('/{id}/get', [VillageController::class, 'getVillage'])->name('get');
        Route::put('/{id}', [VillageController::class, 'update'])->name('update');
        Route::delete('/{id}', [VillageController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [VillageController::class, 'export'])->name('export');
        Route::post('/import/excel', [VillageController::class, 'import'])->name('import');
        Route::get('/download/template', [VillageController::class, 'downloadTemplate'])->name('download.template');
    });

    // Campus Routes
    Route::prefix('campuses')->name('campuses.')->group(function () {
        Route::get('/', [CampusController::class, 'index'])->name('index');
        Route::post('/', [CampusController::class, 'store'])->name('store');
        Route::get('/{id}/get', [CampusController::class, 'getCampus'])->name('get');
        Route::put('/{id}', [CampusController::class, 'update'])->name('update');
        Route::delete('/{id}', [CampusController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [CampusController::class, 'export'])->name('export');
        Route::post('/import/excel', [CampusController::class, 'import'])->name('import');
        Route::get('/download/template', [CampusController::class, 'downloadTemplate'])->name('download.template');
    });
    // Jurusan Routes
    Route::prefix('jurusans')->name('jurusans.')->group(function () {
        Route::get('/', [JurusanController::class, 'index'])->name('index');
        Route::post('/', [JurusanController::class, 'store'])->name('store');
        Route::get('/{id}/get', [JurusanController::class, 'getJurusan'])->name('get');
        Route::put('/{id}', [JurusanController::class, 'update'])->name('update');
        Route::delete('/{id}', [JurusanController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [JurusanController::class, 'export'])->name('export');
        Route::post('/import/excel', [JurusanController::class, 'import'])->name('import');
        Route::get('/download/template', [JurusanController::class, 'downloadTemplate'])->name('download.template');
    });

    // Pengasuh Routes
    Route::prefix('pengasuhs')->name('pengasuhs.')->group(function () {
        Route::get('/', [PengasuhController::class, 'index'])->name('index');
        Route::post('/', [PengasuhController::class, 'store'])->name('store');
        Route::get('/{id}/get', [PengasuhController::class, 'getPengasuh'])->name('get');
        Route::put('/{id}', [PengasuhController::class, 'update'])->name('update');
        Route::delete('/{id}', [PengasuhController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [PengasuhController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/export/excel', [PengasuhController::class, 'export'])->name('export');
        Route::post('/import/excel', [PengasuhController::class, 'import'])->name('import');
        Route::get('/download/template', [PengasuhController::class, 'downloadTemplate'])->name('download.template');
    });

    // Admin Routes
    Route::prefix('admins')->name('admins.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/', [AdminController::class, 'store'])->name('store');
        Route::get('/{id}/get', [AdminController::class, 'getAdmin'])->name('get');
        Route::put('/{id}', [AdminController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [AdminController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/export/excel', [AdminController::class, 'export'])->name('export');
        Route::post('/import/excel', [AdminController::class, 'import'])->name('import');
        Route::get('/download/template', [AdminController::class, 'downloadTemplate'])->name('download.template');
    });

    // Mahasiswa Routes
    Route::prefix('mahasiswas')->name('mahasiswas.')->group(function () {
        Route::get('/', [MahasiswaController::class, 'index'])->name('index');
        Route::get('/create', [MahasiswaController::class, 'create'])->name('create');
        Route::post('/', [MahasiswaController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MahasiswaController::class, 'edit'])->name('edit');
        Route::get('/{id}/get', [MahasiswaController::class, 'getMahasiswa'])->name('get');
        Route::put('/{id}', [MahasiswaController::class, 'update'])->name('update');
        Route::delete('/{id}', [MahasiswaController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [MahasiswaController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/export/excel', [MahasiswaController::class, 'export'])->name('export');
        Route::post('/import/excel', [MahasiswaController::class, 'import'])->name('import');
        Route::get('/download/template', [MahasiswaController::class, 'downloadTemplate'])->name('download.template');
    });
    //pengelola routes
    Route::prefix('pengelolas')->name('pengelolas.')->group(function () {
        Route::get('/', [PengelolaController::class, 'index'])->name('index');
        Route::post('/', [PengelolaController::class, 'store'])->name('store');
        Route::get('/{id}/get', [PengelolaController::class, 'getPengelola'])->name('get');
        Route::put('/{id}', [PengelolaController::class, 'update'])->name('update');
        Route::delete('/{id}', [PengelolaController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [PengelolaController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/export/excel', [PengelolaController::class, 'export'])->name('export');
        Route::post('/import/excel', [PengelolaController::class, 'import'])->name('import');
        Route::get('/download/template', [PengelolaController::class, 'downloadTemplate'])->name('download.template');
    });

    Route::prefix('frontdesks')->name('frontdesks.')->group(function () {
        Route::get('/', [FrontdeskController::class, 'index'])->name('index');
        Route::post('/', [FrontdeskController::class, 'store'])->name('store');
        Route::get('/{id}/get', [FrontdeskController::class, 'getFrontdesk'])->name('get');
        Route::put('/{id}', [FrontdeskController::class, 'update'])->name('update');
        Route::delete('/{id}', [FrontdeskController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [FrontdeskController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/export/excel', [FrontdeskController::class, 'export'])->name('export');
        Route::post('/import/excel', [FrontdeskController::class, 'import'])->name('import');
        Route::get('/download/template', [FrontdeskController::class, 'downloadTemplate'])->name('download.template');
    });
    Route::prefix('superadmins')->name('superadmins.')->group(function () {
        Route::get('/', [SuperAdminController::class, 'index'])->name('index');
        Route::post('/', [SuperAdminController::class, 'store'])->name('store');
        Route::get('/{id}/get', [SuperAdminController::class, 'getSuperadmin'])->name('get');
        Route::put('/{id}', [SuperAdminController::class, 'update'])->name('update');
        Route::delete('/{id}', [SuperAdminController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [SuperAdminController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/export/excel', [SuperAdminController::class, 'export'])->name('export');
        Route::post('/import/excel', [SuperAdminController::class, 'import'])->name('import');
        Route::get('/download/template', [SuperAdminController::class, 'downloadTemplate'])->name('download.template');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // My Account Routes
    Route::get('/my-account', [ProfileController::class, 'myAccount'])->name('profile.my-account');
    Route::put('/my-account', [ProfileController::class, 'updateAccount'])->name('profile.update-account');
    Route::put('/my-account/social-media', [ProfileController::class, 'updateSocialMedia'])->name('profile.update-social-media');

    // Reset Password Routes
    Route::get('/reset-password', [ProfileController::class, 'resetPasswordForm'])->name('profile.reset-password-form');
    Route::post('/reset-password', [App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');
});

require __DIR__ . '/auth.php';

// API Wilayah (cascading select — accessible oleh semua role yang login)
Route::middleware('auth')->prefix('api/wilayah')->name('api.wilayah.')->group(function () {
    Route::get('/provinces',             [ProvinceController::class, 'apiList'])->name('provinces');
    Route::get('/cities/{provinceCode}', [CityController::class, 'apiByProvince'])->name('cities');
    Route::get('/districts/{cityCode}',  [DistrictController::class, 'apiByCity'])->name('districts');
    Route::get('/villages/{districtCode}', [VillageController::class, 'apiByDistrict'])->name('villages');

    // Endpoint by ID (untuk cascading select di form yang diakses semua role)
    Route::get('/cities-by-province/{provinceId}',   [CityController::class, 'apiByProvinceId'])->name('cities.by.province');
    Route::get('/districts-by-city/{cityId}',         [DistrictController::class, 'apiByCityId'])->name('districts.by.city');
    Route::get('/villages-by-district/{districtId}',  [VillageController::class, 'apiByDistrictId'])->name('villages.by.district');
});

// API Jurusan by Campus (accessible oleh semua role yang login)
Route::middleware('auth')->get('/api/jurusans-by-campus/{campusId}', [JurusanController::class, 'apiByCampus'])->name('api.jurusans.by.campus');

// Plotting pengasuh <-> mahasiswa (restricted to admin & superadmin)
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('pengasuh-mahasiswas')->name('pengasuh-mahasiswas.')->group(function () {
    Route::get('/', [PengasuhMahasiswaController::class, 'index'])->name('index');
    Route::get('/list', [PengasuhMahasiswaController::class, 'list'])->name('list');
    Route::get('/unassigned', [PengasuhMahasiswaController::class, 'unassigned'])->name('unassigned');
    Route::get('/export/excel', [PengasuhMahasiswaController::class, 'export'])->name('export');
    Route::post('/import/excel', [PengasuhMahasiswaController::class, 'import'])->name('import');
    Route::get('/download/template', [PengasuhMahasiswaController::class, 'downloadTemplate'])->name('download.template');
    Route::post('/', [PengasuhMahasiswaController::class, 'store'])->name('store');
    Route::delete('/{id}', [PengasuhMahasiswaController::class, 'destroy'])->name('destroy');
});

// Ajuan Cuti Keagamaan
use App\Http\Controllers\CutiKeagamaanController;

Route::middleware(['auth'])->prefix('ajuan-cuti-keagamaan')->name('ajuan-cuti-keagamaan.')->group(function () {
    Route::get('/', [CutiKeagamaanController::class, 'index'])->name('index');
    Route::get('/export', [CutiKeagamaanController::class, 'export'])->name('export');
    Route::get('/create', [CutiKeagamaanController::class, 'create'])->middleware('role:mahasiswa')->name('create');
    Route::post('/', [CutiKeagamaanController::class, 'store'])->middleware('role:mahasiswa')->name('store');
    Route::get('/{id}', [CutiKeagamaanController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [CutiKeagamaanController::class, 'edit'])->middleware('role:mahasiswa')->name('edit');
    Route::put('/{id}', [CutiKeagamaanController::class, 'update'])->middleware('role:mahasiswa')->name('update');
    Route::delete('/{id}', [CutiKeagamaanController::class, 'destroy'])->middleware('role:mahasiswa')->name('destroy');
    Route::post('/{id}/verify', [CutiKeagamaanController::class, 'verify'])->middleware('role:pengasuh,admin,pengelola')->name('verify');
    Route::get('/{id}/persetujuan', [CutiKeagamaanController::class, 'persetujuan'])->middleware('role:pengasuh,admin,pengelola,mahasiswa')->name('persetujuan');
});
Route::middleware(['auth'])->prefix('ajuan-cuti-urgent')->name('ajuan-cuti-urgent.')->group(function () {
    Route::get('/', [AjuanUrgentController::class, 'index'])->name('index');
    Route::get('/export', [AjuanUrgentController::class, 'export'])->name('export');
    Route::get('/create', [AjuanUrgentController::class, 'create'])->middleware('role:pengasuh')->name('create');
    Route::post('/', [AjuanUrgentController::class, 'store'])->middleware('role:pengasuh')->name('store');
    Route::get('/{id}', [AjuanUrgentController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AjuanUrgentController::class, 'edit'])->middleware('role:mahasiswa')->name('edit');
    Route::put('/{id}', [AjuanUrgentController::class, 'update'])->middleware('role:mahasiswa')->name('update');
    Route::delete('/{id}', [AjuanUrgentController::class, 'destroy'])->middleware('role:mahasiswa')->name('destroy');
    Route::post('/{id}/verify', [AjuanUrgentController::class, 'verify'])->middleware('role:pengasuh,admin,pengelola')->name('verify');
    Route::get('/{id}/persetujuan', [AjuanUrgentController::class, 'persetujuan'])->middleware('role:pengasuh,admin,pengelola,mahasiswa')->name('persetujuan');
});
Route::middleware(['auth'])->prefix('ajuan-cuti-extend')->name('ajuan-cuti-extend.')->group(function () {
    Route::get('/', [AjuanExtendController::class, 'index'])->name('index');
    Route::get('/export', [AjuanExtendController::class, 'export'])->name('export');
    Route::get('/create', [AjuanExtendController::class, 'create'])->middleware('role:pengasuh')->name('create');
    Route::post('/', [AjuanExtendController::class, 'store'])->middleware('role:pengasuh')->name('store');
    Route::get('/{id}', [AjuanExtendController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AjuanExtendController::class, 'edit'])->middleware('role:mahasiswa')->name('edit');
    Route::put('/{id}', [AjuanExtendController::class, 'update'])->middleware('role:mahasiswa')->name('update');
    Route::delete('/{id}', [AjuanExtendController::class, 'destroy'])->middleware('role:mahasiswa')->name('destroy');
    Route::post('/{id}/verify', [AjuanExtendController::class, 'verify'])->middleware('role:pengasuh,admin,pengelola')->name('verify');
    Route::get('/{id}/persetujuan', [AjuanExtendController::class, 'persetujuan'])->middleware('role:pengasuh,admin,pengelola,mahasiswa')->name('persetujuan');
});
Route::middleware(['auth'])->prefix('ajuan-cuti-kampus')->name('ajuan-cuti-kampus.')->group(function () {
    Route::get('/', [AjuanCutiKampusController::class, 'index'])->name('index');
    Route::get('/export', [AjuanCutiKampusController::class, 'export'])->name('export');
    Route::get('/create', [AjuanCutiKampusController::class, 'create'])->middleware('role:mahasiswa')->name('create');
    Route::post('/', [AjuanCutiKampusController::class, 'store'])->middleware('role:mahasiswa')->name('store');
    Route::get('/{id}', [AjuanCutiKampusController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AjuanCutiKampusController::class, 'edit'])->middleware('role:mahasiswa')->name('edit');
    Route::put('/{id}', [AjuanCutiKampusController::class, 'update'])->middleware('role:mahasiswa')->name('update');
    Route::delete('/{id}', [AjuanCutiKampusController::class, 'destroy'])->middleware('role:mahasiswa')->name('destroy');
    Route::post('/{id}/verify', [AjuanCutiKampusController::class, 'verify'])->middleware('role:pengasuh,admin,pengelola')->name('verify');
    Route::get('/{id}/persetujuan', [AjuanCutiKampusController::class, 'persetujuan'])->middleware('role:pengasuh,admin,pengelola,mahasiswa')->name('persetujuan');
});
Route::middleware(['auth'])->prefix('ajuan-cuti-semester')->name('ajuan-cuti-semester.')->group(function () {
    Route::get('/', [AjuanCutiSemesterController::class, 'index'])->name('index');
    Route::get('/export', [AjuanCutiSemesterController::class, 'export'])->name('export');
    Route::get('/create', [AjuanCutiSemesterController::class, 'create'])->middleware('role:mahasiswa')->name('create');
    Route::post('/', [AjuanCutiSemesterController::class, 'store'])->middleware('role:mahasiswa')->name('store');
    Route::get('/{id}', [AjuanCutiSemesterController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AjuanCutiSemesterController::class, 'edit'])->middleware('role:mahasiswa')->name('edit');
    Route::put('/{id}', [AjuanCutiSemesterController::class, 'update'])->middleware('role:mahasiswa')->name('update');
    Route::delete('/{id}', [AjuanCutiSemesterController::class, 'destroy'])->middleware('role:mahasiswa')->name('destroy');
    Route::post('/{id}/verify', [AjuanCutiSemesterController::class, 'verify'])->middleware('role:pengasuh,admin,pengelola')->name('verify');
    Route::get('/{id}/persetujuan', [AjuanCutiSemesterController::class, 'persetujuan'])->middleware('role:pengasuh,admin,pengelola,mahasiswa')->name('persetujuan');
});
Route::middleware(['auth'])->prefix('ajuan-cuti-mandiri')->name('ajuan-cuti-mandiri.')->group(function () {
    Route::get('/', [AjuanMandiriController::class, 'index'])->name('index');
    Route::get('/export', [AjuanMandiriController::class, 'export'])->name('export');
    Route::get('/create', [AjuanMandiriController::class, 'create'])->middleware('role:mahasiswa')->name('create');
    Route::post('/', [AjuanMandiriController::class, 'store'])->middleware('role:mahasiswa')->name('store');
    Route::get('/{id}', [AjuanMandiriController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AjuanMandiriController::class, 'edit'])->middleware('role:mahasiswa')->name('edit');
    Route::put('/{id}', [AjuanMandiriController::class, 'update'])->middleware('role:mahasiswa')->name('update');
    Route::delete('/{id}', [AjuanMandiriController::class, 'destroy'])->middleware('role:mahasiswa')->name('destroy');
    Route::post('/{id}/verify', [AjuanMandiriController::class, 'verify'])->middleware('role:pengasuh,admin,pengelola')->name('verify');
    Route::get('/{id}/persetujuan', [AjuanMandiriController::class, 'persetujuan'])->middleware('role:pengasuh,admin,pengelola,mahasiswa')->name('persetujuan');
});
