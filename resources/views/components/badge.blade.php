@props(['status'])

@php
    $hijau = 'bg-green-50 text-green-700 ring-green-600/20';
    $biru = 'bg-blue-50 text-blue-700 ring-blue-600/20';
    $merah = 'bg-red-50 text-red-700 ring-red-600/20';
    $abu = 'bg-slate-100 text-slate-600 ring-slate-500/20';

    $gaya = [
        'aktif' => $hijau,
        'lunas' => $hijau,
        'tersedia' => $hijau,
        'dipesan' => $biru,
        'terisi' => $biru,
        'belum' => $merah,
        'batal' => $merah,
        'selesai' => $abu,
    ];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $gaya[$status] ?? $abu }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ ucfirst($status) }}
</span>