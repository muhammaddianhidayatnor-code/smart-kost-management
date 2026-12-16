<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $period }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; }
        h1 { color: #4F46E5; font-size: 18px; margin: 0; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #CBD5E1; padding: 5px; text-align: left; }
        th { background: #F1F5F9; }
        .kanan { text-align: right; }
        .tebal { font-weight: bold; }
    </style>
</head>
<body>
    @php($rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'))

    <h1>{{ $namaKos }}</h1>
    <p>Laporan keuangan periode {{ $period }}</p>
    <p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <h2>Rekap</h2>
    <table>
        <tr><td>Pendapatan</td><td class="kanan">{{ $rp($pendapatan) }}</td></tr>
        <tr><td>Pengeluaran</td><td class="kanan">{{ $rp($pengeluaran) }}</td></tr>
        <tr class="tebal"><td>Laba bersih</td><td class="kanan">{{ $rp($pendapatan - $pengeluaran) }}</td></tr>
        <tr><td>Total tunggakan (per hari ini)</td><td class="kanan">{{ $rp($totalTunggakan) }}</td></tr>
    </table>

    <h2>Pembayaran</h2>
    <table>
        <tr><th>Tanggal</th><th>Kamar</th><th>Penyewa</th><th>Metode</th><th class="kanan">Nominal</th></tr>
        @forelse ($payments as $payment)
            <tr>
                <td>{{ $payment->paid_at->format('d-m-Y') }}</td>
                <td>{{ $payment->bill->booking->room->room_number }}</td>
                <td>{{ $payment->bill->booking->tenant->name }}</td>
                <td>{{ ucfirst($payment->method) }}</td>
                <td class="kanan">{{ $rp($payment->amount) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada pembayaran.</td></tr>
        @endforelse
    </table>

    <h2>Pengeluaran</h2>
    <table>
        <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="kanan">Nominal</th></tr>
        @forelse ($expenses as $expense)
            <tr>
                <td>{{ $expense->spent_at->format('d-m-Y') }}</td>
                <td>{{ $expense->category }}</td>
                <td>{{ $expense->description }}</td>
                <td class="kanan">{{ $rp($expense->amount) }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Tidak ada pengeluaran.</td></tr>
        @endforelse
    </table>

    <h2>Tunggakan</h2>
    <table>
        <tr><th>Periode</th><th>Kamar</th><th>Penyewa</th><th>Jatuh tempo</th><th class="kanan">Sisa</th></tr>
        @forelse ($arrears as $bill)
            <tr>
                <td>{{ $bill->period }}</td>
                <td>{{ $bill->booking->room->room_number }}</td>
                <td>{{ $bill->booking->tenant->name }}</td>
                <td>{{ $bill->due_date->format('d-m-Y') }}</td>
                <td class="kanan">{{ $rp($bill->amount - ($bill->payments_sum_amount ?? 0)) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada tunggakan.</td></tr>
        @endforelse
    </table>
</body>
</html>