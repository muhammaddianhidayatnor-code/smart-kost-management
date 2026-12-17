<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $period }}</title>
    <style>
        @page { margin: 36px 36px 50px 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; }
        h2 { font-size: 13px; margin: 20px 0 6px; color: #1E293B; }
        p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #CBD5E1; padding: 5px; text-align: left; }
        th { background: #EFF6FF; color: #1D4ED8; }
        .kanan { text-align: right; }
        .tebal { font-weight: bold; }
        .logo { background: #2563EB; color: #FFFFFF; width: 36px; height: 36px; text-align: center; font-size: 22px; line-height: 36px; border-radius: 8px; }
        .kop { border: none; }
        .kop td { border: none; padding: 0; vertical-align: middle; }
        .garis { border-top: 3px solid #2563EB; margin: 10px 0 14px; }
        .hijau { color: #16A34A; }
        .merah { color: #DC2626; }
        .kaki { position: fixed; bottom: -30px; left: 0; right: 0; text-align: center; font-size: 9px; color: #64748B; }
    </style>
</head>
<body>
    @php($rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'))

    {{-- Kop surat --}}
    <table class="kop">
        <tr>
            <td style="width: 44px;"><div class="logo">&#8962;</div></td>
            <td>
                <div style="font-size: 18px; font-weight: bold; color: #2563EB;">Daykos</div>
                <div style="font-size: 10px; color: #64748B;">Kelola kos lebih mudah</div>
            </td>
            <td class="kanan">
                <div style="font-size: 13px; font-weight: bold;">{{ $namaKos }}</div>
                <div style="font-size: 10px; color: #64748B;">Dicetak {{ now()->format('d-m-Y H:i') }}</div>
            </td>
        </tr>
    </table>
    <div class="garis"></div>

    <div style="font-size: 15px; font-weight: bold;">Laporan Keuangan</div>
    <p style="color: #64748B;">Periode {{ $period }}</p>

    <h2>Rekap</h2>
    <table>
        <tr><td>Pendapatan</td><td class="kanan hijau tebal">{{ $rp($pendapatan) }}</td></tr>
        <tr><td>Pengeluaran</td><td class="kanan merah tebal">{{ $rp($pengeluaran) }}</td></tr>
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
                <td class="kanan merah">{{ $rp($bill->amount - ($bill->payments_sum_amount ?? 0)) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada tunggakan.</td></tr>
        @endforelse
    </table>

    <div class="kaki">Laporan ini dibuat otomatis oleh Daykos - {{ $namaKos }}</div>
</body>
</html>