<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Tagihan</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('bills.store') }}" class="flex flex-wrap items-end gap-4 rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
        @csrf
        <label>Bulan tagihan
            <input type="month" name="period" required value="{{ now()->format('Y-m') }}" class="mt-2 block rounded-xl border-slate-300">
        </label>
        <label>Jatuh tempo
            <input type="date" name="due_date" required class="mt-2 block rounded-xl border-slate-300">
        </label>
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-white">Buat tagihan</button>
    </form>

    <div class="mt-6 flex gap-4 text-sm font-semibold">
        @foreach (['' => 'Semua', 'belum' => 'Belum lunas', 'lunas' => 'Lunas'] as $nilai => $teks)
            <a href="{{ route('bills.index', ['status' => $nilai]) }}" class="{{ $status == $nilai ? 'text-indigo-600 underline' : 'text-slate-500' }}">{{ $teks }}</a>
        @endforeach
    </div>

    <div class="mt-3 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    @foreach (['Periode', 'Kamar', 'Penyewa', 'Nominal', 'Jatuh tempo', 'Status', 'Aksi'] as $judul)
                        <th class="px-4 py-3">{{ $judul }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bills as $bill)
                    <tr>
                        <td class="px-4 py-3">{{ $bill->period }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $bill->booking->room->room_number }}</td>
                        <td class="px-4 py-3">{{ $bill->booking->tenant->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $bill->due_date->format('d-m-Y') }}</td>
                        <td class="px-4 py-3 font-semibold {{ $bill->status === 'lunas' ? 'text-green-600' : 'text-red-600' }}">{{ ucfirst($bill->status) }}</td>
                        <td class="px-4 py-3">
                            @if ($bill->status === 'belum')
                                <form method="POST" action="{{ route('bills.destroy', $bill) }}" onsubmit="return confirm('Hapus tagihan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>