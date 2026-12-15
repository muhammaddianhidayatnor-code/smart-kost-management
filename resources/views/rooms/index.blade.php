<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Data Kamar</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <a href="{{ route('rooms.create') }}" class="inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
        Tambah kamar
    </a>

    <div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-4 py-3">No. kamar</th>
                    <th class="px-4 py-3">Harga per bulan</th>
                    <th class="px-4 py-3">Fasilitas</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rooms as $room)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $room->room_number }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $room->facilities ?: '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $room->status === 'tersedia' ? 'bg-green-50 text-green-700' : 'bg-indigo-50 text-indigo-700' }}">
                                {{ ucfirst($room->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('rooms.edit', $room) }}" class="font-semibold text-indigo-600">Ubah</a>
                                <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada kamar. Klik "Tambah kamar".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>