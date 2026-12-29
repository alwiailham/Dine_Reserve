<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\TableFeature;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller CRUD Meja Restoran dan sinkronisasi relasi fitur meja.
 */
class DiningTableController extends Controller
{
    /**
     * Menampilkan seluruh meja restoran beserta fitur dan jumlah riwayat reservasinya.
     */
    public function index(): View
    {
        $tables = DiningTable::with('features')
            ->withCount('reservations')
            ->orderBy('table_number')
            ->get();

        return view('admin.tables.index', compact('tables'));
    }

    /**
     * Menampilkan formulir tambah meja baru beserta pilihan fitur meja.
     */
    public function create(): View
    {
        $features = TableFeature::orderBy('name')->get();

        return view('admin.tables.form', [
            'table' => new DiningTable(['status' => DiningTable::STATUS_AVAILABLE, 'location' => 'Indoor', 'capacity' => 4]),
            'features' => $features,
            'selectedFeatures' => [],
        ]);
    }

    /**
     * Menyimpan meja baru dan menyinkronkan fitur meja yang dicentang admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'table_number' => ['required', 'string', 'max:20', 'unique:dining_tables,table_number'],
            'capacity' => ['required', 'integer', 'min:1', 'max:30'],
            'location' => ['required', 'in:Indoor,Outdoor,VIP'],
            'status' => ['required', 'in:available,maintenance,inactive'],
            'features' => ['nullable', 'array'],
            'features.*' => ['exists:table_features,id'],
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah terdaftar.',
            'capacity.min' => 'Kapasitas meja minimal 1 orang.',
        ]);

        // Simpan nomor meja dalam huruf kapital agar penamaan konsisten (mis. T01, T02)
        $table = DiningTable::create([
            'table_number' => strtoupper(trim($validated['table_number'])),
            'capacity' => $validated['capacity'],
            'location' => $validated['location'],
            'status' => $validated['status'],
        ]);

        // Sinkronisasi relasi many-to-many pada tabel pivot dining_table_features
        $table->features()->sync($validated['features'] ?? []);

        return redirect()->route('admin.tables.index')
            ->with('success', "Meja {$table->table_number} berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit meja beserta daftar fitur yang sudah terpilih.
     */
    public function edit(DiningTable $table): View
    {
        $features = TableFeature::orderBy('name')->get();
        $selectedFeatures = $table->features()->pluck('table_features.id')->all();

        return view('admin.tables.form', compact('table', 'features', 'selectedFeatures'));
    }

    /**
     * Memperbarui data meja dan menyinkronkan ulang fitur meja.
     */
    public function update(Request $request, DiningTable $table): RedirectResponse
    {
        $validated = $request->validate([
            'table_number' => ['required', 'string', 'max:20', Rule::unique('dining_tables', 'table_number')->ignore($table->id)],
            'capacity' => ['required', 'integer', 'min:1', 'max:30'],
            'location' => ['required', 'in:Indoor,Outdoor,VIP'],
            'status' => ['required', 'in:available,maintenance,inactive'],
            'features' => ['nullable', 'array'],
            'features.*' => ['exists:table_features,id'],
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah terdaftar.',
        ]);

        $table->update([
            'table_number' => strtoupper(trim($validated['table_number'])),
            'capacity' => $validated['capacity'],
            'location' => $validated['location'],
            'status' => $validated['status'],
        ]);

        $table->features()->sync($validated['features'] ?? []);

        return redirect()->route('admin.tables.index')
            ->with('success', "Meja {$table->table_number} berhasil diperbarui.");
    }

    /**
     * Menghapus meja secara aman (ditolak jika masih memiliki riwayat reservasi).
     */
    public function destroy(DiningTable $table): RedirectResponse
    {
        if ($table->reservations()->exists()) {
            return back()->with('error', "Meja {$table->table_number} tidak dapat dihapus karena memiliki riwayat reservasi. Ubah status menjadi 'Nonaktif' sebagai gantinya.");
        }

        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus.');
    }
}
