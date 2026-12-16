<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">{{ $expense->exists ? 'Ubah Pengeluaran' : 'Catat Pengeluaran' }}</h1></x-slot>

    @php($input = 'mt-2 w-full rounded-xl border-slate-300')

    <form method="POST" action="{{ $expense->exists ? route('expenses.update', $expense) : route('expenses.store') }}"
          class="max-w-2xl space-y-5 rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
        @csrf
        @if ($expense->exists)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
        @endif

        <label class="block">Kategori
            <select name="category" class="{{ $input }}">
                @foreach (\App\Models\Expense::CATEGORIES as $kategori)
                    <option value="{{ $kategori }}" @selected(old('category', $expense->category) === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">Keterangan
            <input name="description" required value="{{ old('description', $expense->description) }}" class="{{ $input }}">
        </label>

        <label class="block">Nominal (Rp, tanpa titik)
            <input type="number" name="amount" min="1" required value="{{ old('amount', $expense->amount) }}" class="{{ $input }}">
        </label>

        <label class="block">Tanggal
            <input type="date" name="spent_at" required value="{{ old('spent_at', $expense->spent_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="{{ $input }}">
        </label>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-white">Simpan</button>
        <a href="{{ route('expenses.index') }}" class="ml-3 text-slate-500">Batal</a>
    </form>
</x-app-layout>