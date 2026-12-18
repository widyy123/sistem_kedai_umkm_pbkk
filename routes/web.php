<?php

use App\Http\Controllers\Admin\AntreanController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\PesananController;
use App\Models\Menu;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $menuUnggulan = Menu::where('is_tersedia', true)
        ->where('stok', '>', 0)
        ->take(6)
        ->get();
    $reviews = Review::latest()->take(6)->get();
    $rataRating = round((float) Review::avg('rating'), 1);
    $totalReview = Review::count();

    return view('user.beranda', compact(
        'menuUnggulan',
        'reviews',
        'rataRating',
        'totalReview'
    ));
})->name('beranda');

Route::get('/tentang', function () {
    $reviews = Review::latest()->get();
    $rataRating = round((float) Review::avg('rating'), 1);
    $totalReview = Review::count();

    return view('user.tentang', compact('reviews', 'rataRating', 'totalReview'));
})->name('tentang');

Route::get('/kontak', function () {
    return view('user.kontak');
})->name('kontak');

Route::post('/ulasan', function (Request $request) {
    $validated = $request->validate([
        'nama_pelanggan' => ['nullable', 'string', 'max:100'],
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'komentar' => ['nullable', 'string', 'max:500'],
    ]);

    Review::create([
        'nama_pelanggan' => trim((string) ($validated['nama_pelanggan'] ?? '')) ?: 'Pelanggan KedaiKita',
        'rating' => $validated['rating'],
        'komentar' => $validated['komentar'] ?? null,
    ]);

    return back()->with('success', 'Terima kasih! Penilaian bintang Anda berhasil dikirim.');
})->name('ulasan.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('user')->name('user.')->group(function () {
    Route::get('/menu', [PesananController::class, 'indexMenu'])->name('menu.index');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/antrean', [PesananController::class, 'statusAntrean'])->name('antrean.status');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean.index');
    Route::patch('/antrean/{pesanan}/status', [AntreanController::class, 'updateStatus'])->name('antrean.status');
    Route::patch('/antrean/{pesanan}/konfirmasi-bayar', [AntreanController::class, 'konfirmasiBayar'])->name('antrean.konfirmasi-bayar');
    Route::get('/laporan/selesai', [AntreanController::class, 'laporanSelesai'])->name('laporan.selesai');
    Route::patch('/menus/{menu}/restok', [MenuController::class, 'restok'])->name('menus.restok');
    Route::resource('menus', MenuController::class);
});