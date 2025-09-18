<?php

use Illuminate\Support\Facades\Route;

// ===================== SUPER ADMIN ROUTES =====================
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    // Login/Logout
    Route::get('/login', [App\Http\Controllers\Auth\SuperAdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\SuperAdminLoginController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Auth\SuperAdminLoginController::class, 'logout'])->name('logout');

    // Routes with Super Admin Middleware
    Route::middleware(['super.admin'])->group(function () {
        Route::get('/', [App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])->name('dashboard');

        // Kelola Akun Admin
        Route::prefix('admin-accounts')->name('admin-accounts.')->group(function () {
            Route::get('/', [App\Http\Controllers\SuperAdmin\AdminAccountController::class, 'index'])->name('index');
            Route::post('/', [App\Http\Controllers\SuperAdmin\AdminAccountController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [App\Http\Controllers\SuperAdmin\AdminAccountController::class, 'edit'])->name('edit');
            Route::put('/{id}', [App\Http\Controllers\SuperAdmin\AdminAccountController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\SuperAdmin\AdminAccountController::class, 'destroy'])->name('destroy');
            Route::put('/{id}/toggle-status', [App\Http\Controllers\SuperAdmin\AdminAccountController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Pengaduan (sama seperti admin biasa)
        Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\PengaduanController::class, 'index'])->name('index');
            Route::get('/{id}', [App\Http\Controllers\Admin\PengaduanController::class, 'show'])->name('show');
            Route::put('/{id}/status', [App\Http\Controllers\Admin\PengaduanController::class, 'updateStatus'])->name('updateStatus');
            Route::post('/{id}/tanggapan', [App\Http\Controllers\Admin\PengaduanController::class, 'storeTanggapan'])->name('storeTanggapan');
        });

        // Bagian Terkait (sama seperti admin biasa)
        Route::prefix('bagian-terkait')->name('bagian-terkait.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'index'])->name('index');
            Route::post('/', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'show'])->name('show');
            Route::put('/{id}', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'destroy'])->name('destroy');
        });

        // Kontributor (sama seperti admin biasa)
        Route::prefix('kontributor')->name('kontributor.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\KontributorController::class, 'index'])->name('index');
            Route::get('/{nim}/detail', [App\Http\Controllers\Admin\KontributorController::class, 'show'])->name('show');
            Route::get('/{nim}/modal', [App\Http\Controllers\Admin\KontributorController::class, 'modal'])->name('modal');
            Route::get('/{nim}/detail-alt', [App\Http\Controllers\Admin\KontributorController::class, 'detail'])->name('detail');
        });

        // Laporan (sama seperti admin biasa)
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('index');
            Route::get('/cetak', [App\Http\Controllers\Admin\LaporanController::class, 'cetak'])->name('cetak');
        });

        // Reviews (tanpa bulk delete)
        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('index');
            Route::delete('/{id}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('destroy');
        });

        // Profile
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [App\Http\Controllers\SuperAdmin\ProfileController::class, 'index'])->name('index');
            Route::put('/', [App\Http\Controllers\SuperAdmin\ProfileController::class, 'update'])->name('update');
        });
    });
});

// ===================== ADMIN ROUTES =====================
Route::prefix('admin')->name('admin.')->group(function () {
    // Login/Logout
    Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');

    // Registration routes (tanpa PIN verification)
    Route::get('/register', [App\Http\Controllers\Auth\AdminRegisterController::class, 'showRegistrationForm'])->name('register.form');
    Route::post('/register', [App\Http\Controllers\Auth\AdminRegisterController::class, 'register'])->name('register.store');

    // Routes with Admin Middleware
    Route::middleware(['admin'])->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/notifikasi/aktivitas', [App\Http\Controllers\Admin\DashboardController::class, 'getLatestAktivitas'])->name('notifikasi.aktivitas');
    
        // Pengaduan
        Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\PengaduanController::class, 'index'])->name('index');
            Route::get('/{id}', [App\Http\Controllers\Admin\PengaduanController::class, 'show'])->name('show');
            Route::put('/{id}/status', [App\Http\Controllers\Admin\PengaduanController::class, 'updateStatus'])->name('updateStatus');
            Route::post('/{id}/tanggapan', [App\Http\Controllers\Admin\PengaduanController::class, 'storeTanggapan'])->name('storeTanggapan');
        });

        // Bagian Terkait
        Route::prefix('bagian-terkait')->name('bagian-terkait.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'index'])->name('index');
            Route::post('/', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'show'])->name('show');
            Route::put('/{id}', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\Admin\BagianTerkaitController::class, 'destroy'])->name('destroy');
        });

        // Kontributor
        Route::prefix('kontributor')->name('kontributor.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\KontributorController::class, 'index'])->name('index');
            Route::get('/{nim}/detail', [App\Http\Controllers\Admin\KontributorController::class, 'show'])->name('show');
            Route::get('/{nim}/modal', [App\Http\Controllers\Admin\KontributorController::class, 'modal'])->name('modal');
            Route::get('/{nim}/detail-alt', [App\Http\Controllers\Admin\KontributorController::class, 'detail'])->name('detail');
        });

        // Laporan
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('index');
            Route::get('/cetak', [App\Http\Controllers\Admin\LaporanController::class, 'cetak'])->name('cetak');
        });

        // Profile
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('index');
            Route::put('/', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('update');
        });
        
        // Reviews (tanpa bulk delete)
        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('index');
            Route::put('/{id}/rating', [App\Http\Controllers\Admin\ReviewController::class, 'updateRating'])->name('update-rating');
            Route::delete('/{id}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('destroy');
        });
    });
});

// ===================== USER ROUTES =====================
Route::prefix('user')->group(function () {
    // Home
    Route::get('/', [App\Http\Controllers\User\HomeController::class, 'index'])->name('user.home');

    // Laporan
    Route::get('/laporan', [App\Http\Controllers\User\LaporanController::class, 'index'])->name('user.laporan.index');
    Route::get('/laporan/buat', [App\Http\Controllers\User\LaporanController::class, 'create'])->name('user.laporan.create');
    Route::post('/laporan/simpan', [App\Http\Controllers\User\LaporanController::class, 'store'])->name('user.laporan.store');
    Route::get('/laporan/{kode}', [App\Http\Controllers\User\LaporanController::class, 'show'])->name('user.laporan.detail');
    Route::post('/laporan/{id}/rating', [App\Http\Controllers\User\LaporanController::class, 'simpanRating'])->name('user.laporan.rating');

    // Cek Laporan
    Route::get('/cek-laporan', [App\Http\Controllers\User\CekLaporanController::class, 'index'])->name('user.cek.index');
    Route::post('/cek-laporan', [App\Http\Controllers\User\CekLaporanController::class, 'search'])->name('user.cek.search');

    // Lupa Kode
    Route::get('/lupa-kode', [App\Http\Controllers\User\KodeLupaController::class, 'index'])->name('user.kode.index');
    Route::post('/lupa-kode', [App\Http\Controllers\User\KodeLupaController::class, 'send'])->name('user.kode.kirim');
});

// ===================== WELCOME PAGE =====================
Route::get('/', function () {
    return view('welcome');
});

// ===================== GMAIL OAUTH CALLBACK =====================
Route::get('/auth/gmail/callback', function () {
    return 'Callback received. Check console for tokens.';
});
Route::get('/test-gmail', function() {
    try {
        $gmailService = new \App\Services\GmailService();
        $result = $gmailService->testConnection();
        return response()->json($result);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
});