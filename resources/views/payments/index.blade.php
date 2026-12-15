<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Pembayaran</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <a href="{{ route('payments.create') }}" class="inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">Catat pembayaran</a>

    <div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    @foreach (['Tanggal', 'Periode', 'Kamar', 'Penyewa', 'Nominal', 'Metode', 'Aksi'] as $judul)
                        <th class="px-4 py-3">{{ $judul }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-4 py-3">{{ $payment->paid_at->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">{{ $payment->bill->period }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $payment->bill->booking->room->room_number }}</td>
                        <td class="px-4 py-3">{{ $payment->bill->booking->tenant->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ ucfirst($payment->method) }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Hapus pembayaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>