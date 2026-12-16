<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Pengumuman</h1></x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <a href="{{ route('announcements.create') }}" class="inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">Buat pengumuman</a>

    <div class="mt-4 space-y-4">
        @forelse ($announcements as $announcement)
            <article class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-xs text-slate-500">{{ $announcement->published_at->format('d-m-Y') }}</p>
                <h2 class="mt-1 text-lg font-bold">{{ $announcement->title }}</h2>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $announcement->content }}</p>

                <div class="mt-4 flex gap-4 text-sm">
                    <a href="{{ route('announcements.edit', $announcement) }}" class="font-semibold text-indigo-600">Ubah</a>
                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-semibold text-red-600">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl bg-white p-10 text-center text-sm text-slate-500 shadow-sm">Belum ada pengumuman.</div>
        @endforelse
    </div>
</x-app-layout>