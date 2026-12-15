<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Catat Pembayaran</h1></x-slot>

    @php($input = 'mt-2 w-full rounded-xl border-slate-300')

    <form method="POST" action="{{ route('payments.store') }}" class="max-w-2xl space-y-5 rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
        @csrf

        @if ($errors->any())
            <div class="rounded-xl bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
        @endif

        <label class="block">Tagihan
            <select name="bill_id" required class="{{ $input }}">
                @forelse ($bills as $bill)
                    @php($sisa = $bill->amount - ($bill->payments_sum_amount ?? 0))
                    <option value="{{ $bill->id }}" @selected(old('bill_id') == $bill->id)>
                        {{ $bill->period }} - Kamar {{ $bill->booking->room->room_number }} - {{ $bill->booking->tenant->name }} - sisa Rp {{ number_format($sisa, 0, ',', '.') }}
                    </option>
                @empty
                    <option value="">Tidak ada tagihan belum lunas</option>
                @endforelse
            </select>
        </label>

        <label class="block">Nominal (Rp, tanpa titik)
            <input type="number" name="amount" min="1" required value="{{ old('amount') }}" class="{{ $input }}">
        </label>

        <label class="block">Tanggal bayar
            <input type="date" name="paid_at" required value="{{ old('paid_at', now()->format('Y-m-d')) }}" class="{{ $input }}">
        </label>

        <label class="block">Metode
            <select name="method" class="{{ $input }}">
                <option value="tunai" @selected(old('method') === 'tunai')>Tunai</option>
                <option value="transfer" @selected(old('method') === 'transfer')>Transfer</option>
            </select>
        </label>

        <label class="block">Catatan (boleh kosong)
            <input name="notes" value="{{ old('notes') }}" class="{{ $input }}">
        </label>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-white">Simpan pembayaran</button>
        <a href="{{ route('payments.index') }}" class="ml-3 text-slate-500">Batal</a>
    </form>
</x-app-layout>