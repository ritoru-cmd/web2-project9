<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventarisAjaxController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KategoriController;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\LaporanInventarisController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get(
        '/login',
        [AuthController::class, 'showLogin']
    )->name('login');

    Route::post(
        '/login',
        [AuthController::class, 'login']
    )->name('login.process');

});

Route::middleware('auth')->group(function () {

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    )->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::middleware('admin')->group(function () {

        Route::get(
            '/inventaris/create',
            [InventarisController::class, 'create']
        )->name('inventaris.create');

        Route::post(
            '/inventaris',
            [InventarisController::class, 'store']
        )->name('inventaris.store');

        Route::get(
            '/inventaris/{inventari}/edit',
            [InventarisController::class, 'edit']
        )->name('inventaris.edit');

        Route::put(
            '/inventaris/{inventari}',
            [InventarisController::class, 'update']
        )->name('inventaris.update');

        Route::delete(
            '/inventaris/{inventari}',
            [InventarisController::class, 'destroy']
        )->name('inventaris.destroy');

    });
    Route::middleware('auth')->group(function () {
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/inventaris', [LaporanInventarisController::class, 'index'])
                ->name('inventaris.index');
            Route::get('/inventaris/pdf', [LaporanInventarisController::class, 'pdf'])
                ->name('inventaris.pdf');
            Route::get('/inventaris/excel', [LaporanInventarisController::class, 'excel'])
                ->name('inventaris.excel');
        });
    });


    Route::prefix('ajax')->name('ajax.')->group(function () {

        Route::get(
            '/inventaris',
            [InventarisAjaxController::class, 'index']
        )->name('inventaris.index');

        Route::get(
            '/inventaris/data',
            [InventarisAjaxController::class, 'data']
        )->name('inventaris.data');

        Route::get(
            '/inventaris/{inventari}/detail',
            [InventarisAjaxController::class, 'detail']
        )->name('inventaris.detail');

        Route::patch(
            '/inventaris/{inventari}/kondisi',
            [InventarisAjaxController::class, 'updateKondisi']
        )->name('inventaris.kondisi');

        Route::delete(
            '/inventaris/{inventari}',
            [InventarisAjaxController::class, 'destroy']
        )->middleware('admin')
            ->name('inventaris.destroy');

        Route::get(
            '/inventaris/search',
            [InventarisAjaxController::class, 'search']
        )->name('inventaris.search');

    });

    Route::resource(
        'inventaris',
        InventarisController::class
    )->only(['index', 'show']);

    Route::resource(
        'kategori',
        KategoriController::class
    )->middleware('admin');

    Route::post(
        '/kategori/quick-store',
        [KategoriController::class, 'quickStore']
    )->middleware('admin')
        ->name('kategori.quick-store');



});