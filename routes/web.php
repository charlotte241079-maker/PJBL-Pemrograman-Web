
<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUmkmController;
use App\Http\Controllers\AdminVisualizationController;
use App\Http\Controllers\AdminIngredientCategoryController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| LOGIN DAN REGISTRASI
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');
});

/*
|--------------------------------------------------------------------------
| STATUS PENDAFTARAN UMKM
|--------------------------------------------------------------------------
*/

Route::view('/pendaftaran/pending', 'auth.pending')
    ->name('account.pending');

Route::view('/pendaftaran/rejected', 'auth.rejected')
    ->name('account.rejected');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Data Pembelian
        Route::get('/pembelian', [PurchaseController::class, 'index'])
            ->name('pembelian.index');

        // Data Pengeluaran
        Route::view('/pengeluaran', 'pengeluaran.index')
            ->name('pengeluaran.index');

        // Persetujuan Pendaftaran UMKM
        Route::get('/pendaftaran', [AdminUmkmController::class, 'pendaftaran'])
            ->name('pendaftaran.index');

        Route::post('/pendaftaran/{umkm}/approve', [AdminUmkmController::class, 'approve'])
            ->name('pendaftaran.approve');

        Route::post('/pendaftaran/{umkm}/reject', [AdminUmkmController::class, 'reject'])
            ->name('pendaftaran.reject');

        // Data Seluruh UMKM
        Route::get('/umkm', [AdminUmkmController::class, 'index'])
            ->name('umkm.index');

        // Visualisasi Data
        Route::get('/visualisasi-data', [AdminVisualizationController::class, 'index'])
            ->name('visualisasi.index');

        // Pengelolaan Kategori Stok
        Route::get('/kategori-stok', [AdminIngredientCategoryController::class, 'index'])
            ->name('kategori-stok.index');

        Route::post('/kategori-stok', [AdminIngredientCategoryController::class, 'store'])
            ->name('kategori-stok.store');

        Route::put('/kategori-stok/{category}', [AdminIngredientCategoryController::class, 'update'])
            ->name('kategori-stok.update');

        Route::delete('/kategori-stok/{category}', [AdminIngredientCategoryController::class, 'destroy'])
            ->name('kategori-stok.destroy');
    });

/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS UMKM
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS UMKM
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:umkm'])->group(function () {

    // Dashboard UMKM
    Route::view('/dashboard', 'dashboard.index')
        ->name('dashboard');

    // Stok Bahan
    Route::view('/stok-bahan', 'stok-bahan.index')
        ->name('stok-bahan.index');

    // Pembelian
    Route::get('/pembelian', [PurchaseController::class, 'index'])
        ->name('pembelian.index');

    Route::post('/pembelian', [PurchaseController::class, 'store'])
        ->name('pembelian.store');

    // Pengeluaran
    Route::view('/pengeluaran', 'pengeluaran.index')
        ->name('pengeluaran.index');

    // Analisis Data
    Route::view('/analisis-data', 'analisis-data.index')
        ->name('analisis-data.index');

    // Rekap Laporan
    Route::get('/rekap-laporan', [ReportController::class, 'index'])
        ->name('rekap-laporan.index');

    // Import / Export
    Route::get('/import-export', [ReportController::class, 'importExportPage'])
        ->name('import-export.index');

    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])
        ->name('reports.export.excel');

    Route::post('/reports/import-excel', [ReportController::class, 'importExcel'])
        ->name('reports.import.excel');

    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])
        ->name('reports.export.pdf');

    // Catatan
    Route::get('/catatan', [NoteController::class, 'index'])
        ->name('notes.index');

    Route::post('/catatan', [NoteController::class, 'store'])
        ->name('notes.store');

    Route::delete('/catatan/{note}', [NoteController::class, 'destroy'])
        ->name('notes.destroy');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD UMKM
|--------------------------------------------------------------------------
| Tetap menggunakan URL /dashboard agar tidak mengubah redirect login
| dan tautan dashboard yang sudah digunakan sebelumnya.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:umkm'])->get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [\App\Http\Controllers\AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [\App\Http\Controllers\AuthController::class, 'adminLogin'])->name('admin.login.post');
});

Route::middleware(['auth', 'role:umkm'])->group(function () {
    Route::get('/umkm/create', [\App\Http\Controllers\UmkmAccountController::class, 'create'])->name('umkm.create');
    Route::post('/umkm/store', [\App\Http\Controllers\UmkmAccountController::class, 'store'])->name('umkm.store');
    Route::post('/umkm/switch/{umkm}', [\App\Http\Controllers\UmkmAccountController::class, 'switchUmkm'])->name('umkm.switch');
});