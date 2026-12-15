<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">{{ $booking->exists ? 'Ubah Booking' : 'Tambah Booking' }}</h1></x-slot>

    @php($input = 'mt-2 w-full rounded-xl border-slate-300')

    <form method="POST" action="{{ $booking->exists ? route('booking.update', $booking) : route('booking.store') }}"
          class="max-w-2xl space-y-5 rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
        @csrf
        @if ($booking->exists)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
        @endif

        <label class="block">Kamar
            <select name="room_id" required class="{{ $input }}">
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(old('room_id', $booking->room_id) == $room->id)>{{ $room->room_number }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">Penyewa
            <select name="tenant_id" required class="{{ $input }}">
                @foreach ($tenants as $tenant)
                    <option value="{{ $tenant->id }}" @selected(old('tenant_id', $booking->tenant_id) == $tenant->id)>{{ $tenant->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">Tanggal masuk
            <input type="date" name="start_date" required value="{{ old('start_date', $booking->start_date?->format('Y-m-d')) }}" class="{{ $input }}">
        </label>

        <label class="block">Tanggal keluar (boleh kosong)
            <input type="date" name="end_date" value="{{ old('end_date', $booking->end_date?->format('Y-m-d')) }}" class="{{ $input }}">
        </label>

        <label class="block">Status
            <select name="status" class="{{ $input }}">
                @foreach (['dipesan', 'aktif', 'selesai', 'batal'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $booking->status) === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </label>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-white">Simpan booking</button>
        <a href="{{ route('booking.index') }}" class="ml-3 text-slate-500">Batal</a>
    </form>
</x-app-layout>