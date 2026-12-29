<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TableFeature;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD Fitur Meja (contoh: Dekat jendela, Area outdoor, Ruang privat).
 */
class TableFeatureController extends Controller
{
    public function index(): View
    {
        $features = TableFeature::withCount('tables')->orderBy('name')->get();

        return view('admin.table-features.index', compact('features'));
    }

    public function create(): View
    {
        return view('admin.table-features.form', ['feature' => new TableFeature()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:table_features,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama fitur meja wajib diisi.',
            'name.unique' => 'Nama fitur meja sudah ada.',
        ]);

        TableFeature::create($validated);

        return redirect()->route('admin.table-features.index')
            ->with('success', 'Fitur meja berhasil ditambahkan.');
    }

    public function edit(TableFeature $tableFeature): View
    {
        return view('admin.table-features.form', ['feature' => $tableFeature]);
    }

    public function update(Request $request, TableFeature $tableFeature): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('table_features', 'name')->ignore($tableFeature->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $tableFeature->update($validated);

        return redirect()->route('admin.table-features.index')
            ->with('success', 'Fitur meja berhasil diperbarui.');
    }

    public function destroy(TableFeature $tableFeature): RedirectResponse
    {
        $tableFeature->delete();

        return redirect()->route('admin.table-features.index')
            ->with('success', 'Fitur meja berhasil dihapus.');
    }
}
