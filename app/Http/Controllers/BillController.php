<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Booking;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $bills = Bill::with(['booking.room', 'booking.tenant'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('due_date')
            ->get();

        return view('bills.index', compact('bills', 'status'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period' => ['required', 'date_format:Y-m'],
            'due_date' => ['required', 'date'],
        ]);

        $jumlah = 0;

        foreach (Booking::with('room')->where('status', 'aktif')->get() as $booking) {
            // firstOrCreate mencegah tagihan ganda pada bulan yang sama
            $bill = Bill::firstOrCreate(
                ['booking_id' => $booking->id, 'period' => $data['period']],
                ['amount' => $booking->room->price, 'due_date' => $data['due_date']]
            );

            $jumlah += $bill->wasRecentlyCreated ? 1 : 0;
        }

        return redirect()->route('bills.index')->with('status', "$jumlah tagihan baru dibuat.");
    }

    public function destroy(Bill $bill)
    {
        abort_if($bill->status === 'lunas', 403, 'Tagihan lunas tidak boleh dihapus.');
        $bill->delete();
        abort_if($bill->payments()->exists(), 403, 'Tagihan ini sudah memiliki pembayaran.');

        return redirect()->route('bills.index')->with('status', 'Tagihan berhasil dihapus.');
    }
}