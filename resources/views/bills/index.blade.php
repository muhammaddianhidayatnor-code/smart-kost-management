<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-extrabold">Tagihan</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('bills.store') }}" class="flex flex-wrap items-end gap-4 rounded-2xl bg-white p-6 text-sm font-semibold">
        @csrf
        <label>Bulan tagihan
            <input type="month" name="period" required value="{{ now()->format('Y-m') }}" class="mt-2 block rounded-xl border-slate-300">
        </label>
        <label>Jatuh tempo
            <input type="date" name="due_date" required class="mt-2 block rounded-xl border-slate-300">
        </label>
        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-white hover:bg-blue-700">Buat tagihan</button>
    </form>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach (['' => 'Semua', 'belum' => 'Belum lunas', 'lunas' => 'Lunas'] as $nilai => $teks)
            <a href="{{ route('bills.index', ['status' => $nilai]) }}"
               class="rounded-full px-4 py-1.5 text-sm font-semibold transition {{ $status == $nilai ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                {{ $teks }}
            </a>
        @endforeach
    </div>

    <div class="mt-3 overflow-x-auto rounded-2xl bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200">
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
                        <td class="px-4 py-3 font-bold">{{ $bill->booking->room->room_number }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">
                                    {{ strtoupper(substr($bill->booking->tenant->name, 0, 1)) }}
                                </span>
                                {{ $bill->booking->tenant->name }}
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $bill->due_date->format('d-m-Y') }}</td>
                        <td class="px-4 py-3"><x-badge :status="$bill->status" /></td>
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