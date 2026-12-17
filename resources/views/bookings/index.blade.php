<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-extrabold">Booking & Kontrak</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <a href="{{ route('booking.create') }}" class="inline-block rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Tambah booking</a>

    <div class="mt-4 overflow-x-auto rounded-2xl bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200">
                <tr>
                    @foreach (['Kamar', 'Penyewa', 'Masuk', 'Keluar', 'Status', 'Aksi'] as $judul)
                        <th class="px-4 py-3">{{ $judul }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $booking->room->room_number }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">
                                    {{ strtoupper(substr($booking->tenant->name, 0, 1)) }}
                                </span>
                                {{ $booking->tenant->name }}
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $booking->start_date->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">{{ $booking->end_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="px-4 py-3"><x-badge :status="$booking->status" /></td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('booking.edit', $booking) }}" class="font-semibold text-blue-600">Ubah</a>
                                <form method="POST" action="{{ route('booking.destroy', $booking) }}" onsubmit="return confirm('Hapus booking ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>