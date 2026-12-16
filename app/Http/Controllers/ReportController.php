<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Expense;
use App\Models\Kost;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.index', $this->data($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->data($request);

        return Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4')
            ->stream('laporan-' . $data['period'] . '.pdf');
    }

    private function data(Request $request): array
    {
        $period = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('period'))
            ? $request->query('period')
            : now()->format('Y-m');

        $start = Carbon::createFromFormat('!Y-m', $period);

        $payments = Payment::with('bill.booking.room', 'bill.booking.tenant')
            ->whereYear('paid_at', $start->year)
            ->whereMonth('paid_at', $start->month)
            ->orderBy('paid_at')
            ->get();

        $expenses = Expense::whereYear('spent_at', $start->year)
            ->whereMonth('spent_at', $start->month)
            ->orderBy('spent_at')
            ->get();

        // Tunggakan = tagihan belum lunas yang sudah lewat jatuh tempo (kondisi hari ini)
        $arrears = Bill::with('booking.room', 'booking.tenant')
            ->withSum('payments', 'amount')
            ->where('status', 'belum')
            ->whereDate('due_date', '<', today())
            ->orderBy('due_date')
            ->get();

        return [
            'period' => $period,
            'namaKos' => Kost::first()?->name ?? 'Smart Kost',
            'payments' => $payments,
            'expenses' => $expenses,
            'arrears' => $arrears,
            'pendapatan' => $payments->sum('amount'),
            'pengeluaran' => $expenses->sum('amount'),
            'totalTunggakan' => $arrears->sum(fn ($bill) => $bill->amount - ($bill->payments_sum_amount ?? 0)),
        ];
    }
}