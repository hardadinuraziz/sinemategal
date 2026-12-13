<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

// Beranda Sinema Tegal
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/presentasi', [HomeController::class, 'presentation'])->name('presentation');

// Autentikasi & Demo Switcher (khusus local/testing)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/demo-switch/{user}', [AuthController::class, 'switchDemoUser'])->name('demo.switch');

// Sinema / Film (Katalog Publik)
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/movies/{slug}/watch', [MovieController::class, 'watch'])->name('movies.watch');

// Musik / Nada Tegalan (Katalog Publik & Pemutar)
Route::get('/music', [MusicController::class, 'index'])->name('music.index');
Route::get('/music/{slug}', [MusicController::class, 'show'])->name('music.show');
Route::post('/player/tracks/{id}/play', [MusicController::class, 'playTrack'])->name('player.tracks.play');
Route::get('/player/tracks/{id}/lyrics', [MusicController::class, 'getLyrics'])->name('player.tracks.lyrics');
Route::get('/player/playlists/{id}', [MusicController::class, 'getPlaylistData'])->name('player.playlists.data');
Route::post('/api/tracks/{id}/play', [MusicController::class, 'playTrack'])->name('api.tracks.play');
Route::get('/api/tracks/{id}/lyrics', [MusicController::class, 'getLyrics'])->name('api.tracks.lyrics');
Route::get('/api/playlists/{id}', [MusicController::class, 'getPlaylistData'])->name('api.playlists.data');

// Paket Langganan VIP (Halaman Informasi Publik)
Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');

// Payment Gateway Webhook (Publik — diverifikasi tanda tangan SHA-512 Midtrans)
Route::post('/payments/midtrans/webhook', [PaymentController::class, 'webhook'])->name('payments.webhook');

// Rute Terautentikasi (Transaksi, Tiket, Dompet, Checkout)
Route::middleware('auth')->group(function (): void {
    Route::post('/movies/{movie}/buy-ticket', [MovieController::class, 'buyTicket'])->name('movies.buy-ticket');
    Route::post('/subscriptions/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');

    Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('tickets.mine');

    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/topup', [WalletController::class, 'topup'])->name('wallet.topup');

    Route::get('/payments/{orderId}', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payments/{orderId}/check-status', [PaymentController::class, 'checkStatus'])->name('payments.check-status');
    Route::post('/payments/{orderId}/simulate-paid', [PaymentController::class, 'simulatePaid'])->name('payments.simulate-paid');
    Route::post('/payments/{orderId}/cancel', [PaymentController::class, 'cancel'])->name('payments.cancel');
});

// Fallback media route when running on read-only serverless filesystems (e.g. Vercel /tmp)
Route::get('/tmp-media/{dir}/{filename}', function (string $dir, string $filename) {
    abort_unless(in_array($dir, ['images', 'videos'], true), 404);
    $safeName = basename($filename);
    $path = "/tmp/uploads/{$dir}/{$safeName}";
    abort_unless(is_file($path), 404);

    return response()->file($path);
})->where('filename', '[A-Za-z0-9._-]+')->name('tmp-media.show');

// Admin / Kurator Hub
Route::prefix('admin')->name('admin.')->group(function (): void {
    // Halaman portal admin menampilkan gerbang login terpisah bila belum terautentikasi sebagai admin/kurator
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Seluruh endpoint manajemen & mutasi dilindungi middleware auth + admin (RBAC)
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/movies', [AdminController::class, 'storeMovie'])->name('movies.store');
        Route::put('/movies/{movie}', [AdminController::class, 'updateMovie'])->name('movies.update');
        Route::delete('/movies/{movie}', [AdminController::class, 'destroyMovie'])->name('movies.destroy');

        Route::post('/tracks', [AdminController::class, 'storeTrack'])->name('tracks.store');
        Route::put('/tracks/{track}', [AdminController::class, 'updateTrack'])->name('tracks.update');
        Route::delete('/tracks/{track}', [AdminController::class, 'destroyTrack'])->name('tracks.destroy');

        Route::post('/users/{user}/toggle-vip', [AdminController::class, 'toggleUserVip'])->name('users.toggle-vip');
        Route::post('/users/{user}/add-balance', [AdminController::class, 'addUserBalance'])->name('users.add-balance');
        Route::post('/users/{user}/change-role', [AdminController::class, 'updateUserRole'])->name('users.change-role');
    });
});
