<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProdukController;

use App\Http\Controllers\MahasiswaController;

use App\Http\Controllers\ProductController;

use App\Http\Controllers\JurusanController;

use App\Http\Controllers\MatakuliahController;

use App\Http\Controllers\BukuController;

use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello Laravel!';
});

Route::get('/halo', function () {

    return 'Halo, selamat datang di Laravel 13!';

});

// Arrow function (lebih ringkas)
Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// Parameter wajib
Route::get('/profil/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});
// Parameter opsional (beri nilai default)
Route::get('/kategori/{nama?}', function (?string $nama = 'semua') {
    return "Menampilkan kategori: {$nama}";
});
// Lebih dari satu parameter
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {
    return "Kelas {$kode}, NIM {$nim}";
});

Route::get('/artikel/{id}', function (int $id) {
    return "Artikel nomor {$id}";
})->whereNumber('id');

Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');

// Route::view tidak memerlukan closure
Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/kontak', function () {
    return view('kontak', ['email' => 'info@kampus.ac.id']);
})->name('kontak');

Route::prefix('admin')
->name('admin.')
->group(function(){

Route::get('/dashboard', function(){
    return "Dashboard Admin";
})
->name('dashboard');


Route::get('/pengaturan', function(){
    return "Pengaturan Admin";
})
->name('pengaturan');

});

Route::redirect('/beranda','/');

Route::fallback(function(){
    return response(
        'Halaman tidak ditemukan (kustom).',
        404
        );

});

Route::get('/produk',
[ProdukController::class,'index'])
->name('produk.index');


Route::get('/produk/{id}',
[ProdukController::class,'show'])
->name('produk.show');

Route::get('/profil',
    [MahasiswaController::class, 'profil']
)->name('mahasiswa.profil');

Route::get('/mahasiswa',
[MahasiswaController::class,'daftar'])
->name('mahasiswa.daftar');

Route::get(
    '/mahasiswa/{nim}',
    [MahasiswaController::class,'detail']
)
->name('mahasiswa.detail');

Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/{id}',
  function ($id) {
    return 'Produk #' . $id;
  });

Route::get('/products/{id}', [ProductController::class, 'show']);

// Route::get('/jurusan', [JurusanController::class, 'index']);

// Route::get('/jurusan/{id}', [JurusanController::class, 'show']);

Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
    ->whereNumber('id')
    ->name('jurusan.show');

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');

Route::get('/buku/create', [BukuController::class, 'create'])
    ->name('buku.create');

Route::post('/buku', [BukuController::class, 'store'])
    ->name('buku.store');

Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])
    ->whereNumber('id')
    ->name('jurusan.edit');

Route::put('/jurusan/{id}', [JurusanController::class, 'update'])
    ->whereNumber('id')
    ->name('jurusan.update');

Route::get('/join/inner', [PeminjamanController::class, 'inner'])
    ->name('join.inner');

Route::get('/join/left', [PeminjamanController::class, 'left'])
    ->name('join.left');

Route::get('/join/relasi', [PeminjamanController::class, 'relasi'])
    ->name('join.relasi');

Route::get('/join/aktif', [PeminjamanController::class, 'aktif'])
    ->name('join.aktif');

Route::get('/join/jumlah', [PeminjamanController::class, 'jumlah'])
    ->name('join.jumlah');