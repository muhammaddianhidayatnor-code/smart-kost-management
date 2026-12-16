<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Pengaturan</h1></x-slot>

    <div class="grid max-w-3xl gap-4 sm:grid-cols-2">
        <a href="{{ route('kost.edit') }}" class="rounded-2xl bg-white p-6 shadow-sm hover:ring-2 hover:ring-indigo-600">
            <h2 class="font-bold">Profil usaha kos</h2>
            <p class="mt-2 text-sm text-slate-500">Ubah nama, alamat, telepon, dan deskripsi kos.</p>
        </a>

        <a href="{{ route('profile.edit') }}" class="rounded-2xl bg-white p-6 shadow-sm hover:ring-2 hover:ring-indigo-600">
            <h2 class="font-bold">Akun admin</h2>
            <p class="mt-2 text-sm text-slate-500">Ubah nama, email, dan kata sandi untuk login.</p>
        </a>
    </div>
</x-app-layout>