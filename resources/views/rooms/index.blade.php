<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-extrabold">Data Kamar</h1></x-slot>

    @php
        // Penyewa yang sedang menempati tiap kamar
        $penyewaAktif = \App\Models\Booking::with('tenant')->where('status', 'aktif')->get()->keyBy('room_id');

        $filter = [
            'semua' => ['Semua', $rooms->count()],
            'tersedia' => ['Tersedia', $rooms->where('status', 'tersedia')->count()],
            'terisi' => ['Terisi', $rooms->where('status', 'terisi')->count()],
        ];
    @endphp

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <div x-data="{ cari: '', filter: 'semua' }">

        {{-- Pencarian dan tombol tambah --}}
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[16rem] flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input x-model="cari" type="search" placeholder="Cari nomor kamar atau fasilitas..."
                       class="w-full rounded-xl border-slate-300 bg-white py-2.5 pl-10">
            </div>
            <a href="{{ route('rooms.create') }}" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Tambah kamar</a>
        </div>

        {{-- Tombol filter --}}
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($filter as $kunci => [$label, $jumlah])
                <button type="button" @click="filter = '{{ $kunci }}'"
                        :class="filter === '{{ $kunci }}' ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50'"
                        class="rounded-full px-4 py-1.5 text-sm font-semibold transition">
                    {{ $label }} <span class="opacity-70">{{ $jumlah }}</span>
                </button>
            @endforeach
        </div>

        {{-- Kartu kamar --}}
        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($rooms as $room)
                @php
                    $penghuni = $penyewaAktif->get($room->id)?->tenant;
                    $kataKunci = strtolower($room->room_number . ' ' . $room->facilities);
                @endphp

                <article x-show="(filter === 'semua' || filter === @js($room->status)) && @js($kataKunci).includes(cari.toLowerCase())"
                         class="flex flex-col rounded-2xl border-l-4 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md {{ $room->status === 'terisi' ? 'border-blue-600' : 'border-green-500' }}">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-2xl font-extrabold">{{ $room->room_number }}</h2>
                        <x-badge :status="$room->status" />
                    </div>

                    <p class="mt-2 text-lg font-bold text-blue-600">
                        Rp {{ number_format($room->price, 0, ',', '.') }}
                        <span class="text-sm font-medium text-slate-400">/ bulan</span>
                    </p>

                    <p class="mt-2 text-sm text-slate-500">{{ $room->facilities ?: 'Belum ada fasilitas dicatat.' }}</p>

                    @if ($penghuni)
                        <div class="mt-3 flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 text-sm">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                                {{ strtoupper(substr($penghuni->name, 0, 1)) }}
                            </span>
                            <span class="truncate font-semibold">{{ $penghuni->name }}</span>
                        </div>
                    @endif

                    <div class="mt-auto flex gap-4 border-t border-slate-100 pt-4 text-sm">
                        <a href="{{ route('rooms.edit', $room) }}" class="font-semibold text-blue-600">Ubah</a>
                        <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-red-600">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white py-12 text-center text-sm text-slate-500">
                    Belum ada kamar. Klik "Tambah kamar" untuk memulai.
                </p>
            @endforelse
        </div>
    </div>
</x-app-layout>