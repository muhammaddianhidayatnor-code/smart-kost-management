<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">{{ $room->exists ? 'Ubah Kamar' : 'Tambah Kamar' }}</h1></x-slot>

    @php($input = 'w-full rounded-xl border-slate-300 focus:border-indigo-600 focus:ring-indigo-600')

    <form method="POST" action="{{ $room->exists ? route('rooms.update', $room) : route('rooms.store') }}"
          class="max-w-2xl space-y-5 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($room->exists)
            @method('PUT')
        @endif

        <div>
            <label for="room_number" class="mb-2 block text-sm font-semibold">Nomor kamar</label>
            <input id="room_number" name="room_number" required value="{{ old('room_number', $room->room_number) }}" class="{{ $input }}">
            @error('room_number') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="price" class="mb-2 block text-sm font-semibold">Harga sewa per bulan (Rp, tanpa titik)</label>
            <input id="price" name="price" type="number" min="0" required value="{{ old('price', $room->price) }}" class="{{ $input }}">
            @error('price') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="facilities" class="mb-2 block text-sm font-semibold">Fasilitas</label>
            <textarea id="facilities" name="facilities" rows="3" class="{{ $input }}">{{ old('facilities', $room->facilities) }}</textarea>
            @error('facilities') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="mb-2 block text-sm font-semibold">Status</label>
            <select id="status" name="status" class="{{ $input }}">
                @foreach (['tersedia' => 'Tersedia', 'terisi' => 'Terisi'] as $nilai => $teks)
                    <option value="{{ $nilai }}" @selected(old('status', $room->status) === $nilai)>{{ $teks }}</option>
                @endforeach
            </select>
            @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">Simpan kamar</button>
            <a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-slate-500">Batal</a>
        </div>
    </form>
</x-app-layout>