<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ActivityReportController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // DASHBOARD & STOK (Bisa diakses semua role yang login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stok-barang', [ProductController::class, 'index'])->name('stok.index');

    // STOCK TRANSACTIONS
    Route::prefix('stock-transactions')
        ->name('stock-transactions.')
        ->group(function () {
            // Index umum
            Route::get('/', [StockTransactionController::class, 'index'])->name('index');
            Route::patch('/{transaction}/accept', [StockTransactionController::class, 'accept'])->name('accept');
            Route::get('/{transaction}/edit', [StockTransactionController::class, 'edit'])->name('edit');
            Route::put('/{transaction}', [StockTransactionController::class, 'update'])->name('update');
            Route::delete('/{transaction}', [StockTransactionController::class, 'destroy'])->name('destroy');

            /*
        |--------------------------------------------------------------------------
        | STAFF GUDANG
        |--------------------------------------------------------------------------
        */
            Route::middleware('staff_gudang')->group(function () {
                // BARANG MASUK
                Route::get('/incoming', [StockTransactionController::class, 'incomingIndex'])->name('incoming.index');
                Route::get('/incoming/{transaction}/detail', [StockTransactionController::class, 'showDetail'])->name('incoming.detail');
                Route::post('/incoming/{transaction}/confirm', [StockTransactionController::class, 'confirmIncoming'])->name('incoming.confirm');
                Route::post('/incoming', [StockTransactionController::class, 'storeIncoming'])->name('incoming.store');

                // BARANG KELUAR
                Route::get('/outgoing', [StockTransactionController::class, 'outgoingIndex'])->name('outgoing.index');
                Route::get('/outgoing/{transaction}/detail', [StockTransactionController::class, 'showDetail'])->name('outgoing.detail');
                Route::post('/outgoing/{transaction}/confirm', [StockTransactionController::class, 'confirmOutgoing'])->name('outgoing.confirm');
                Route::post('/outgoing', [StockTransactionController::class, 'storeOutgoing'])->name('outgoing.store');
            });
        });

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('stock-opnames', StockOpnameController::class);
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/stock-minimum', [ProductController::class, 'stockMinimum'])->name('products.stock-minimum');
        Route::post('/stock-minimum', [ProductController::class, 'updateStockMinimum'])->name('products.stock-minimum.update');
        Route::get('/reports/user-activity', [ActivityReportController::class, 'index'])->name('reports.user-activity');
    });

    /*
    |--------------------------------------------------------------------------
    | MANAJER GUDANG
    |--------------------------------------------------------------------------
    */
    Route::middleware('manajer_gudang')->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
        Route::get('/products/import', [ProductController::class, 'importView'])->name('products.import-view');
        Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
        Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');

        Route::prefix('reports')
            ->name('reports.')
            ->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::post('/generate', [ReportController::class, 'generate'])->name('generate');
            });
    });
});
