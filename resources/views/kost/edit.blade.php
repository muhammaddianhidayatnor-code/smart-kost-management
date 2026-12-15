<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold">Data Kos</h1>
    </x-slot>

    <div class="max-w-2xl rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('kost.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold">Nama kos</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $kost->name) }}"
                       class="w-full rounded-xl border-slate-300 focus:border-indigo-600 focus:ring-indigo-600">
                @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-semibold">Nomor telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $kost->phone) }}"
                       class="w-full rounded-xl border-slate-300 focus:border-indigo-600 focus:ring-indigo-600">
                @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-semibold">Alamat</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full rounded-xl border-slate-300 focus:border-indigo-600 focus:ring-indigo-600">{{ old('address', $kost->address) }}</textarea>
                @error('address') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-semibold">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border-slate-300 focus:border-indigo-600 focus:ring-indigo-600">{{ old('description', $kost->description) }}</textarea>
                @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
                Simpan data kos
            </button>
        </form>
    </div>
</x-app-layout>