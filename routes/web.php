<?php                

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Models\Produk; // 1. Tambahkan ini di paling atas agar Route mengenali Model Produk

Route::get('/', function () {
    return view('welcome');
});

// 2. Perbarui Route Dashboard agar mengambil data jumlah produk & total stok secara dinamis
Route::get('/dashboard', function () {
    $total_produk = Produk::count(); // Menghitung total model baju
    $total_stok = Produk::sum('stok'); // Menjumlahkan seluruh kuantitas stok di gudang

    return view('dashboard', compact('total_produk', 'total_stok'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Bawaan Breeze untuk Profile (Wajib ada agar tidak error Route Not Found)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ... rute lainnya seperti dashboard, pesanan, dll ...

// PASTIKAN SEMUA ROUTE PRODUK INI ADA DAN MEMILIKI ->name() YANG JELAS:
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');



// Route untuk Pesanan dan Pelanggan
Route::get('/pesanan', function () {
    return view('pesanan.index');
})->name('pesanan.index');

Route::get('/pelanggan', function () {
    return view('pelanggan.index');
})->name('pelanggan.index');

require __DIR__.'/auth.php';