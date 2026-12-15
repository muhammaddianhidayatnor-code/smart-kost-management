<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Data Penyewa</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <a href="{{ route('tenants.create') }}" class="inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">Tambah penyewa</a>

    <div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    @foreach (['Nama', 'NIK', 'Telepon', 'Alamat', 'Aksi'] as $judul)
                        <th class="px-4 py-3">{{ $judul }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tenants as $tenant)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $tenant->name }}</td>
                        <td class="px-4 py-3">{{ $tenant->nik ?: '-' }}</td>
                        <td class="px-4 py-3">{{ $tenant->phone }}</td>
                        <td class="px-4 py-3">{{ $tenant->address ?: '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('tenants.edit', $tenant) }}" class="font-semibold text-indigo-600">Ubah</a>
                                <form method="POST" action="{{ route('tenants.destroy', $tenant) }}" onsubmit="return confirm('Hapus penyewa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada penyewa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>