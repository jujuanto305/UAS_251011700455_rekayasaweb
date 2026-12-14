<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalKeretaController as Jadwal;
use Illuminate\Support\Facades\Route;

Route::get('/', [Jadwal::class, 'beranda'])->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/jadwal/pdf', [Jadwal::class, 'pdf'])->name('jadwal.pdf');
    Route::resource('jadwal', Jadwal::class)->parameters(['jadwal' => 'jadwal']);
});
Route::middleware('auth')->group(function () {
});
Route::get('/gambar/{path}', function (string $path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless($disk->exists($path), 404);
    return $disk->response($path);
})->where('path', '.*');