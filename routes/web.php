<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Virgie Oktavian Ramadhan',
        'kelas' => 'D4SM-4805',
        'nim'   => '707082400087',
    ]);
});

Route::view('/contact', 'pages.contact');

// untuk menampilkan data dari database
Route::get('/product', [ProductController::class, 'index']);

// menampilkan halaman form insert data (WAJIB di atas /product/{id})
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

// memasukkan data dari form ke database
Route::post('/product', [ProductController::class, 'store']);

// menampilkan detail produk berdasarkan id
Route::get('/product/{id}', [ProductController::class, 'show']);

// menampilkan form edit
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// menyimpan data yang sudah diubah
Route::put('/product/{id}', [ProductController::class, 'update']);

// menghapus data berdasarkan id
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// routing resource controller untuk kategori produk
Route::resource('/category', CategoryController::class);