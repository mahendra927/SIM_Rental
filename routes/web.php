<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/')->namespace('Main')->group(function () {
    Route::get('/', 'MainController@index')->name('main');
    Route::get('/detail/{id}', 'MainController@detail')->name('detail'); 
    Route::get('/cek-ketersediaan/{start}/{end}/{id_kendaraan}', 'MainController@ketersediaan')->name('ketersediaan');
    
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', 'MainController@cart')->name('index');
        Route::post('/add', 'MainController@addCart')->name('add');
        Route::get('/remove/{id}', 'MainController@removeCart')->name('remove');
        Route::post('/checkout', 'MainController@checkout')->name('checkout');
        Route::post('/add-driver', 'MainController@addDriver')->name('add.driver');
        Route::post('/remove-driver', 'MainController@removeDriver')->name('remove.driver');
    });
});

Route::prefix('/admin')->namespace('Admin')->name('admin.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/', 'DashboardController@index')->name('dashboard');
    Route::get('/chart/{tahun}', 'DashboardController@chart')->name('chart');
    Route::prefix('/kategori')->name('kategori.')->group(function() {
        Route::get('/', 'KategoriController@index')->name('index');
        Route::get('/render', 'KategoriController@render')->name('render');
        Route::get('/create', 'KategoriController@create')->name('create');
        Route::post('/store', 'KategoriController@store')->name('store');
        Route::get('/edit/{id}', 'KategoriController@edit')->name('edit');
        Route::post('/update', 'KategoriController@update')->name('update');
        Route::post('/delete', 'KategoriController@delete')->name('delete');
    });

    Route::prefix('/kendaraan')->name('kendaraan.')->group(function() {
        Route::get('/', 'KendaraanController@index')->name('index');
        Route::get('/render', 'KendaraanController@render')->name('render');
        Route::get('/create', 'KendaraanController@create')->name('create');
        Route::post('/store', 'KendaraanController@store')->name('store');
        Route::get('/edit/{id}', 'KendaraanController@edit')->name('edit');
        Route::post('/update', 'KendaraanController@update')->name('update');
        Route::post('/delete', 'KendaraanController@delete')->name('delete');
        Route::post('/update-image', 'KendaraanController@updateImage')->name('update.image');
    });

    Route::prefix('/laporan')->name('laporan.')->group(function() {
        Route::get('/', 'LaporanController@index')->name('index');
        // Route::get('/render/{bulan}/{tahun}', 'LaporanController@render')->name('render');
        Route::get('/render/{start}/{end}', 'LaporanController@render')->name('render');
        Route::get('/cetak/{start}/{end}', 'LaporanController@cetak')->name('cetak');
    });

    Route::prefix('/supir')->name('supir.')->group(function() {
        Route::get('/', 'SupirController@index')->name('index');
        Route::get('/render', 'SupirController@render')->name('render');
        Route::get('/create', 'SupirController@create')->name('create');
        Route::post('/store', 'SupirController@store')->name('store');
        Route::get('/edit/{id}', 'SupirController@edit')->name('edit');
        Route::post('/update', 'SupirController@update')->name('update');
        Route::post('/delete', 'SupirController@delete')->name('delete');
    });

    Route::prefix('/pelanggan')->name('pelanggan.')->group(function() {
        Route::get('/', 'PelangganController@index')->name('index');
        Route::get('/render', 'PelangganController@render')->name('render');
        // Route::get('/create', 'PelangganController@create')->name('create');
        Route::post('/delete', 'PelangganController@delete')->name('delete');
        Route::get('/edit/{id}', 'PelangganController@edit')->name('edit');
        Route::post('/update', 'PelangganController@update')->name('update');
    });

    Route::prefix('/peminjaman')->name('peminjaman.')->group(function() {
        Route::get('/', 'PeminjamanController@index')->name('index');
        Route::get('/render', 'PeminjamanController@render')->name('render');
        Route::post('/change-status-pembayaran', 'PeminjamanController@updateStatusPembayaran')->name('status.pembayaran');
        Route::get('/detail-peminjaman/{id}', 'PeminjamanController@detailPeminjaman')->name('detail.peminjaman');
        Route::post('/update', 'PeminjamanController@update')->name('update');
    });

    Route::prefix('/pengembalian')->name('pengembalian.')->group(function() {
        Route::post('/change-status-pengembalian', 'PengembalianController@updateStatusPengembalian')->name('status.pengembalian');
    });
});

Route::namespace('Pelanggan')->group(function () {
    Route::get('/register-form', 'MainController@register')->name('register.form');
    Route::post('/register-proses', 'MainController@registerProses')->name('register.proses');
    Route::prefix('/pelanggan')->middleware(['auth', 'isNotAdmin'])->name('pelanggan.')->group(function () {
        Route::get('/cart/history', 'MainController@histori')->name('peminjaman.histori');
        Route::get('/detail-peminjaman/{id}', 'MainController@detailPeminjaman')->name('detail'); 
        Route::post('/unggah-bukti', 'MainController@unggahBukti')->name('unggah.bukti'); 
    });
});

Route::get('/remove', 'Main\MainController@remove')->name('remove');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
