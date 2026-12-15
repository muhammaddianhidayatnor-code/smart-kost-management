<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">{{ $tenant->exists ? 'Ubah Penyewa' : 'Tambah Penyewa' }}</h1></x-slot>

    <form method="POST" action="{{ $tenant->exists ? route('tenants.update', $tenant) : route('tenants.store') }}"
          class="max-w-2xl space-y-5 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($tenant->exists)
            @method('PUT')
        @endif

        @foreach (['name' => 'Nama lengkap', 'nik' => 'NIK (16 angka, boleh kosong)', 'phone' => 'Nomor telepon', 'address' => 'Alamat asal'] as $kolom => $label)
            <div>
                <label for="{{ $kolom }}" class="mb-2 block text-sm font-semibold">{{ $label }}</label>
                <input id="{{ $kolom }}" name="{{ $kolom }}" value="{{ old($kolom, $tenant->$kolom) }}"
                       class="w-full rounded-xl border-slate-300 focus:border-indigo-600 focus:ring-indigo-600">
                @error($kolom) <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        @endforeach

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white">Simpan penyewa</button>
        <a href="{{ route('tenants.index') }}" class="ml-3 text-sm font-semibold text-slate-500">Batal</a>
    </form>
</x-app-layout>