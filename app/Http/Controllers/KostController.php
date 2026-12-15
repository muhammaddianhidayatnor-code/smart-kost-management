<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KostController extends Controller
{
    // Menampilkan form. Kalau data belum ada, form kosong.
    public function edit(): View
    {
        $kost = Kost::first() ?? new Kost();

        return view('kost.edit', compact('kost'));
    }

    // Menyimpan data. Aplikasi ini hanya memiliki satu kos.
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $kost = Kost::first() ?? new Kost();
        $kost->fill($data)->save();

        return redirect()->route('kost.edit')->with('status', 'Data kos berhasil disimpan.');
    }
}   