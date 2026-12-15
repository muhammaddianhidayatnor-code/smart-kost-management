<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index()
    {
        return view('tenants.index', ['tenants' => Tenant::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('tenants.form', ['tenant' => new Tenant()]);
    }

    public function store(Request $request)
    {
        Tenant::create($this->validated($request));

        return redirect()->route('tenants.index')->with('status', 'Penyewa berhasil ditambahkan.');
    }

    public function edit(Tenant $tenant)
    {
        return view('tenants.form', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $tenant->update($this->validated($request, $tenant));

        return redirect()->route('tenants.index')->with('status', 'Penyewa berhasil diubah.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();

        return redirect()->route('tenants.index')->with('status', 'Penyewa berhasil dihapus.');
    }

    private function validated(Request $request, ?Tenant $tenant = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16', Rule::unique('tenants')->ignore($tenant?->id)],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}