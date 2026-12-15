<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('bill.booking.room', 'bill.booking.tenant')->latest('paid_at')->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bills = Bill::with('booking.room', 'booking.tenant')
            ->withSum('payments', 'amount')
            ->where('status', 'belum')
            ->orderBy('due_date')
            ->get();

        return view('payments.create', compact('bills'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bill_id' => ['required', 'exists:bills,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'paid_at' => ['required', 'date'],
            'method' => ['required', Rule::in(['tunai', 'transfer'])],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $bill = Bill::findOrFail($data['bill_id']);
        $sisa = $bill->amount - $bill->payments()->sum('amount');

        if ($data['amount'] > $sisa) {
            throw ValidationException::withMessages([
                'amount' => 'Nominal melebihi sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ').',
            ]);
        }

        Payment::create($data);
        $this->syncBill($bill);

        return redirect()->route('payments.index')->with('status', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(Payment $payment)
    {
        $bill = $payment->bill;
        $payment->delete();
        $this->syncBill($bill);

        return redirect()->route('payments.index')->with('status', 'Pembayaran berhasil dihapus.');
    }

    // Tagihan lunas bila total pembayaran sudah mencukupi
    private function syncBill(Bill $bill): void
    {
        $bayar = $bill->payments()->sum('amount');

        $bill->update(['status' => $bayar >= $bill->amount ? 'lunas' : 'belum']);
    }
}