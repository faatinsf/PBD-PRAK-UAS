<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;

// MASTER
use App\Http\Controllers\Master\BarangController;
use App\Http\Controllers\Master\SatuanController;
use App\Http\Controllers\Master\VendorController;
use App\Http\Controllers\Master\MarginPenjualanController;

// USER
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\RoleController;

// TRANSAKSI
use App\Http\Controllers\Transaksi\PengadaanController;
use App\Http\Controllers\Transaksi\PenerimaanController;
use App\Http\Controllers\Transaksi\PenjualanController;
use App\Http\Controllers\Transaksi\ReturController;
use App\Http\Controllers\Transaksi\KartuStokController;

// LAPORAN
use App\Http\Controllers\Laporan\{
    LaporanBarangController,
    LaporanVendorController,
    LaporanPenjualanController,
    LaporanReturController,
    LaporanKartuStokController,
    LaporanVendorPengadaanController
};

// SETTING
use App\Http\Controllers\Setting\{
    ProfilSuperAdminController,
    LogAktivitasController
};

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/



// Route untuk menampilkan form login (GET)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('auth.login');

// Route untuk proses login (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Route untuk logout (POST dengan middleware auth)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| SUPERADMIN DASHBOARD + FITUR
|--------------------------------------------------------------------------
*/

Route::middleware([])->group(function () {
    // Dashboard utama Super Admin
    Route::get('/superadmin', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');

    // MASTER DATA
    Route::prefix('master')->group(function () {
        Route::get('/master/barang', [BarangController::class, 'indexx'])->name('barang.index');
        Route::get('/master/barangweb', [BarangController::class,  'filter'])->name('master.barangweb');
    Route::prefix('master/barang')->name('barang.')->group(function () {
    Route::get('/', [BarangController::class, 'index'])->name('index');
    Route::get('/create', [BarangController::class, 'create'])->name('create');
    Route::post('/', [BarangController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [BarangController::class, 'edit'])->name('edit');
    Route::put('/{id}', [BarangController::class, 'update'])->name('update');
    Route::delete('/{id}', [BarangController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/activate', [BarangController::class, 'activate'])->name('activate');
    Route::delete('/{id}/force', [BarangController::class, 'forceDelete'])->name('forceDelete');
}); 
        Route::resource('satuan', SatuanController::class);
        Route::resource('vendor', VendorController::class);
        Route::prefix('master/vendor')->name('vendor.')->group(function () {
    Route::get('/', [VendorController::class, 'index'])->name('index');
    Route::get('/create', [VendorController::class, 'create'])->name('create');
    Route::post('/', [VendorController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [VendorController::class, 'edit'])->name('edit');
    Route::put('/{id}', [VendorController::class, 'update'])->name('update');
    Route::delete('/{id}', [VendorController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/activate', [VendorController::class, 'activate'])->name('activate');
    Route::delete('/{id}/force', [VendorController::class, 'forceDelete'])->name('forceDelete');
});
        Route::get('/master/vendor', [VendorController::class, 'index'])->name('master.vendor');
        Route::resource('margin', MarginPenjualanController::class);

        Route::prefix('master/margin-penjualan')->name('marginpenjualan.')->group(function () {
    Route::get('/', [MarginPenjualanController::class, 'index'])->name('index');
    Route::get('/create', [MarginPenjualanController::class, 'create'])->name('create');
    Route::post('/', [MarginPenjualanController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [MarginPenjualanController::class, 'edit'])->name('edit');
    Route::put('/{id}', [MarginPenjualanController::class, 'update'])->name('update');
    Route::delete('/{id}', [MarginPenjualanController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/activate', [MarginPenjualanController::class, 'activate'])->name('activate');
    Route::delete('/{id}/force', [MarginPenjualanController::class, 'forceDelete'])->name('forceDelete');
});
        Route::get('/CekKoneksi', [HomeController::class, 'CekKoneksi'])->name('CekKoneksi');
    Route::prefix('master/satuan')->name('satuan.')->group(function () {
    Route::get('/', [SatuanController::class, 'index'])->name('index');
    Route::get('/create', [SatuanController::class, 'create'])->name('create');
    Route::post('/', [SatuanController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [SatuanController::class, 'edit'])->name('edit');
    Route::put('/{id}', [SatuanController::class, 'update'])->name('update');
    Route::delete('/{id}', [SatuanController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/activate', [SatuanController::class, 'activate'])->name('activate');
    Route::delete('/{id}/force', [SatuanController::class, 'forceDelete'])->name('forceDelete');
});
    });

    // USER MANAGEMENT
    Route::prefix('user')->group(function () {
        Route::resource('data', UserController::class);
        Route::resource('role', RoleController::class);
    });

 // PENGADAAN
Route::prefix('transaksi/pengadaan')->name('pengadaan.')->group(function () {
    Route::get('/', [PengadaanController::class, 'index'])->name('index');
    Route::get('/create', [PengadaanController::class, 'create'])->name('create');
    Route::post('/', [PengadaanController::class, 'store'])->name('store');
    Route::get('/{id}', [PengadaanController::class, 'show'])->name('show');
    Route::delete('/{id}', [PengadaanController::class, 'destroy'])->name('destroy');
});

// PENERIMAAN
Route::prefix('transaksi/penerimaan')->name('penerimaan.')->group(function () {
    Route::get('/', [PenerimaanController::class, 'index'])->name('index');
    Route::get('/create', [PenerimaanController::class, 'create'])->name('create');
    Route::post('/', [PenerimaanController::class, 'store'])->name('store');
    Route::get('/{id}', [PenerimaanController::class, 'show'])->name('show');
    Route::get('/get-pengadaan/{id}', [PenerimaanController::class, 'getPengadaanDetail'])->name('getPengadaan');
    Route::get('/get-pengadaan/{id}', [PenerimaanController::class, 'getPengadaanDetail'])->name('getPengadaan');
});

// PENJUALAN
Route::prefix('transaksi/penjualan')->name('penjualan.')->group(function () {
    Route::get('/', [PenjualanController::class, 'index'])->name('index');
    Route::get('/create', [PenjualanController::class, 'create'])->name('create');
    Route::post('/', [PenjualanController::class, 'store'])->name('store');
    Route::get('/{id}', [PenjualanController::class, 'show'])->name('show');
    Route::get('/get-stok/{id}', [PenjualanController::class, 'getStok'])->name('getStok');
    Route::delete('/{id}', [PenjualanController::class, 'destroy'])->name('destroy');
});
    
    // AJAX Routes
    Route::get('/cek-stok/{idbarang}', [PenjualanController::class, 'cekStok'])->name('cek-stok');
    Route::post('/hitung-harga-jual', [PenjualanController::class, 'hitungHargaJual'])->name('hitung-harga-jual');
});

// RETUR
Route::prefix('transaksi/retur')->name('retur.')->group(function () {
    Route::get('/', [ReturController::class, 'index'])->name('index');
    Route::get('/create', [ReturController::class, 'create'])->name('create');
    Route::post('/', [ReturController::class, 'store'])->name('store');
    Route::get('/{id}', [ReturController::class, 'show'])->name('show');
    Route::get('/get-penerimaan/{id}', [ReturController::class, 'getPenerimaanDetail'])->name('getPenerimaan');
});

    // TRANSAKSI
    Route::prefix('transaksi')->group(function () {
        Route::resource('pengadaan', PengadaanController::class);
        Route::resource('penerimaan', PenerimaanController::class);
        Route::resource('penjualan', PenjualanController::class);
        Route::resource('retur', ReturController::class);
        Route::resource('kartustok', KartuStokController::class);
    });

    // LAPORAN
    Route::prefix('laporan')->group(function () {
        Route::get('barang', [LaporanBarangController::class, 'index'])->name('laporan.barang');
        Route::get('vendor', [LaporanVendorController::class, 'index'])->name('laporan.vendor');
        Route::get('penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.penjualan');
        Route::get('retur', [LaporanReturController::class, 'index'])->name('laporan.retur');
        Route::get('kartustok', [LaporanKartuStokController::class, 'index'])->name('laporan.kartustok');
        Route::get('vendorpengadaan', [LaporanVendorPengadaanController::class, 'index'])->name('laporan.vendorpengadaan');
    });

    // SETTING
    Route::prefix('setting')->group(function () {
        Route::resource('profil', ProfilSuperAdminController::class);
        Route::resource('log', LogAktivitasController::class);
    });

   
        // KARTU STOK - FIXED: Hanya satu definisi, tanpa duplikasi
        Route::prefix('kartustok')->name('kartustok.')->group(function () {
            Route::get('/', [KartuStokController::class, 'index'])->name('index');
            Route::get('/detail/{id}', [KartuStokController::class, 'getDetailTransaksi'])->name('detail');
            Route::get('/barang/{id}', [KartuStokController::class, 'getStokByBarang'])->name('bybarang');
            Route::get('/stok-terkini/{id}', [KartuStokController::class, 'getStokTerkini'])->name('stokterkini');
        });
  

// routes/web.php
Route::prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::get('/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/', [UserController::class, 'store'])->name('user.store');
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

Route::prefix('role')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->name('role.index');
    Route::get('/create', [RoleController::class, 'create'])->name('role.create');
    Route::post('/', [RoleController::class, 'store'])->name('role.store');
    Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('role.edit');
    Route::put('/{id}', [RoleController::class, 'update'])->name('role.update');
    Route::delete('/{id}', [RoleController::class, 'destroy'])->name('role.destroy');
});