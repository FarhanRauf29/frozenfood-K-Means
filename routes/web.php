<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MerkController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SubKategoriController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\BarangKeluarController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('/user', UserController::class);
Route::get('/userdetail/{id}', [UserController::class, 'detail']);


Route::get('/dashboard', function () {
    return view('admin.pages.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::prefix('admin')->middleware('auth')->group(function () {
    // Supplier
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create');
    Route::post('/supplier/create', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
    Route::put('/supplier/{supplier}/edit', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    Route::get('/supplierdetail/{id}', [SupplierController::class, 'detail'])->name('supplier.detail');

    // Merk
    Route::get('/merk', [MerkController::class, 'index'])->name('merk.index');
    Route::get('/merk/create', [MerkController::class, 'create'])->name('merk.create');
    Route::post('/merk/create', [MerkController::class, 'store'])->name('merk.store');
    Route::get('/merk/{merk}/edit', [MerkController::class, 'edit'])->name('merk.edit');
    Route::put('/merk/{merk}/edit', [MerkController::class, 'update'])->name('merk.update');
    Route::delete('/merk/{merk}', [MerkController::class, 'destroy'])->name('merk.destroy');
    Route::get('/merkdetail/{id}', [MerkController::class, 'detail'])->name('merk.detail');

    // Produk
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk/create', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}/edit', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('/produkdetail/{id}', [ProdukController::class, 'detail'])->name('produk.detail');
    Route::post('/produk/import', [ProdukController::class, 'import'])->name('produk.import');


    // Kategori
    Route::resource('/kategori', KategoriController::class);

    // Sub Kategori
    Route::resource('/subkategori', SubKategoriController::class);

    // Stok
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/create', [StokController::class, 'create'])->name('stok.create');
    Route::post('/stok/create', [StokController::class, 'store'])->name('stok.store');
    Route::get('/stok/{stok}/edit', [StokController::class, 'edit'])->name('stok.edit');
    Route::put('/stok/{stok}/edit', [StokController::class, 'update'])->name('stok.update');
    Route::delete('/stok/{stok}', [StokController::class, 'destroy'])->name('stok.destroy');
    Route::get('/stokdetail/{id}', [StokController::class, 'detail'])->name('stok.detail');

    // Barang Masuk
    Route::get('/barangmasuk', [BarangMasukController::class, 'index'])->name('barangmasuk.index');
    Route::get('/barangmasuk/create', [BarangMasukController::class, 'create'])->name('barangmasuk.create');
    Route::post('/barangmasuk/create', [BarangMasukController::class, 'store'])->name('barangmasuk.store');
    Route::get('/barangmasuk/{barangmasuk}/edit', [BarangMasukController::class, 'edit'])->name('barangmasuk.edit');
    Route::put('/barangmasuk/{barangmasuk}/edit', [BarangMasukController::class, 'update'])->name('barangmasuk.update');
    Route::delete('/barangmasuk/{barangmasuk}', [BarangMasukController::class, 'destroy'])->name('barangmasuk.destroy');

    // Detail Barang Masuk
    Route::get('/barangmasuk/{id}/detail', [BarangMasukController::class, 'detail'])->name('barangmasuk.detail');
    Route::put('/barangmasuk/{id}/detail/{detailId}', [BarangMasukController::class, 'updateDetail']);
    Route::delete('/barangmasuk/{id}/detail/{detailId}', [BarangMasukController::class, 'destroyDetail']);

    // Barang Keluar
    Route::get('/barangkeluar', [BarangKeluarController::class, 'index'])->name('barangkeluar.index');
    Route::get('/barangkeluar/create', [BarangKeluarController::class, 'create'])->name('barangkeluar.create');
    Route::post('/barangkeluar/create', [BarangKeluarController::class, 'store'])->name('barangkeluar.store');
    Route::get('/barangkeluar/{barangkeluar}/edit', [BarangKeluarController::class, 'edit'])->name('barangkeluar.edit');
    Route::put('/barangkeluar/{barangkeluar}/edit', [BarangKeluarController::class, 'update'])->name('barangkeluar.update');
    Route::delete('/barangkeluar/{barangkeluar}', [BarangKeluarController::class, 'destroy'])->name('barangkeluar.destroy');


    // Detail Barang Keluar
    Route::get('/barangkeluar/{id}/detail', [BarangKeluarController::class, 'detail'])->name('barangkeluar.detail');
    Route::put('/barangkeluar/{id}/detail/{detailId}', [BarangKeluarController::class, 'updateDetail']);
    Route::delete('/barangkeluar/{id}/detail/{detailId}', [BarangKeluarController::class, 'destroyDetail']);

    // Pelanggan
    Route::post('/pelanggan/import', [PelangganController::class, 'import'])->name('pelanggan.import');
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan/create', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
    Route::get('/pelanggandetail/{id}', [PelangganController::class, 'detail'])->name('pelanggan.detail');


    // Penjualan
    Route::post('/penjualan/import', [PenjualanController::class, 'import'])->name('penjualan.import');
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/analisis', [PenjualanController::class, 'analisis'])->name('penjualan.analisis');
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan/create', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/{penjualan}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
    Route::put('/penjualan/{penjualan}/edit', [PenjualanController::class, 'update'])->name('penjualan.update');
    Route::delete('/penjualan/{penjualan}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

    // Detail Penjualan
    Route::get('/penjualan/{id}/detail', [PenjualanController::class, 'detail'])->name('penjualan.detail');
    Route::get('/stok-by-produk/{id}', [StokController::class, 'getByProduk']);

    // Staff
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff/create', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}/edit', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::get('/staffdetail/{id}', [StaffController::class, 'detail'])->name('staff.detail');
});
