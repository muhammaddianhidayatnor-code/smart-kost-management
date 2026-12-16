<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Models\Bill;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Support\Facades\Route;

// Alamat utama langsung diarahkan ke halaman login
Route::redirect('/', '/login');

Route::get('/dashboard', function () {
    // 6 bulan terakhir, dari yang paling lama
    $bulan = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

    return view('dashboard', [
        'totalKamar' => Room::count(),
        'tersedia' => Room::where('status', 'tersedia')->count(),
        'terisi' => Room::where('status', 'terisi')->count(),
        'totalPenyewa' => Tenant::count(),
        'belumBayar' => Bill::where('status', 'belum')->count(),
        'pendapatan' => Payment::whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount'),

        'labels' => $bulan->map(fn ($b) => $b->format('m/Y'))->values()->all(),
        'seriePendapatan' => $bulan->map(fn ($b) => (int) Payment::whereYear('paid_at', $b->year)
            ->whereMonth('paid_at', $b->month)->sum('amount'))->values()->all(),
        'seriePengeluaran' => $bulan->map(fn ($b) => (int) Expense::whereYear('spent_at', $b->year)
            ->whereMonth('spent_at', $b->month)->sum('amount'))->values()->all(),

        'terbaru' => Payment::with('bill.booking.room', 'bill.booking.tenant')
            ->latest('paid_at')->latest('id')->take(5)->get(),
        'jatuhTempo' => Bill::with('booking.room', 'booking.tenant')
            ->where('status', 'belum')
            ->whereDate('due_date', '>=', today())
            ->orderBy('due_date')->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/data-kos', [KostController::class, 'edit'])->name('kost.edit');
    Route::put('/data-kos', [KostController::class, 'update'])->name('kost.update');

    Route::resource('kamar', RoomController::class)
        ->parameters(['kamar' => 'room'])->names('rooms')->except('show');

    Route::resource('penyewa', TenantController::class)
        ->parameters(['penyewa' => 'tenant'])->names('tenants')->except('show');

    Route::resource('booking', BookingController::class)->except('show');

    Route::get('/tagihan', [BillController::class, 'index'])->name('bills.index');
    Route::post('/tagihan', [BillController::class, 'store'])->name('bills.store');
    Route::delete('/tagihan/{bill}', [BillController::class, 'destroy'])->name('bills.destroy');

    Route::resource('pembayaran', PaymentController::class)
        ->parameters(['pembayaran' => 'payment'])
        ->names('payments')
        ->only(['index', 'create', 'store', 'destroy']);

    Route::resource('pengeluaran', ExpenseController::class)
        ->parameters(['pengeluaran' => 'expense'])
        ->names('expenses')
        ->except('show');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');

    Route::resource('pengumuman', AnnouncementController::class)
        ->parameters(['pengumuman' => 'announcement'])
        ->names('announcements')
        ->except('show');

    Route::view('/pengaturan', 'settings.index')->name('settings.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';