<?php

use App\Http\Controllers\KostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BillController;
use App\Models\Bill;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalKamar' => Room::count(),
        'tersedia' => Room::where('status', 'tersedia')->count(),
        'terisi' => Room::where('status', 'terisi')->count(),
        'totalPenyewa' => Tenant::count(),
        'belumBayar' => Bill::where('status', 'belum')->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    
Route::get('/data-kos', [KostController::class, 'edit'])->name('kost.edit');
    Route::put('/data-kos', [KostController::class, 'update'])->name('kost.update');

    Route::resource('kamar', RoomController::class)
        ->parameters(['kamar' => 'room'])->names('rooms')->except('show');
   Route::resource('penyewa', TenantController::class)
        ->parameters(['penyewa' => 'tenant'])->names('tenants')->except('show');
        

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('booking', BookingController::class)->except('show');

    Route::get('/tagihan', [BillController::class, 'index'])->name('bills.index');
Route::post('/tagihan', [BillController::class, 'store'])->name('bills.store');
Route::delete('/tagihan/{bill}', [BillController::class, 'destroy'])->name('bills.destroy');
});

require __DIR__.'/auth.php';