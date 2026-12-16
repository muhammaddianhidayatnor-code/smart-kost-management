<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Pengeluaran</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <div class="mb-4 rounded-2xl bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Total pengeluaran bulan ini</p>
        <p class="mt-2 text-3xl font-bold text-red-600">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</p>
    </div>

    <a href="{{ route('expenses.create') }}" class="inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">Catat pengeluaran</a>

    <div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    @foreach (['Tanggal', 'Kategori', 'Keterangan', 'Nominal', 'Aksi'] as $judul)
                        <th class="px-4 py-3">{{ $judul }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($expenses as $expense)
                    <tr>
                        <td class="px-4 py-3">{{ $expense->spent_at->format('d-m-Y') }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $expense->category }}</td>
                        <td class="px-4 py-3">{{ $expense->description }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('expenses.edit', $expense) }}" class="font-semibold text-indigo-600">Ubah</a>
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada pengeluaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>