<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">{{ $announcement->exists ? 'Ubah Pengumuman' : 'Buat Pengumuman' }}</h1></x-slot>

    @php($input = 'mt-2 w-full rounded-xl border-slate-300')

    <form method="POST" action="{{ $announcement->exists ? route('announcements.update', $announcement) : route('announcements.store') }}"
          class="max-w-2xl space-y-5 rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
        @csrf
        @if ($announcement->exists)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
        @endif

        <label class="block">Judul
            <input name="title" required value="{{ old('title', $announcement->title) }}" class="{{ $input }}">
        </label>

        <label class="block">Isi pengumuman
            <textarea name="content" rows="6" required class="{{ $input }}">{{ old('content', $announcement->content) }}</textarea>
        </label>

        <label class="block">Tanggal
            <input type="date" name="published_at" required value="{{ old('published_at', $announcement->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="{{ $input }}">
        </label>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-white">Simpan</button>
        <a href="{{ route('announcements.index') }}" class="ml-3 text-slate-500">Batal</a>
    </form>
</x-app-layout> 