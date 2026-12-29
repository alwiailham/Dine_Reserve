<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller CRUD Kategori Menu untuk Administrator.
 */
class CategoryController extends Controller
{
    /**
     * Menampilkan seluruh daftar kategori beserta jumlah menu di dalamnya.
     */
    public function index(): View
    {
        $categories = Category::withCount('menus')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menampilkan formulir tambah kategori baru.
     */
    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true])]);
    }

    /**
     * Memvalidasi dan menyimpan kategori baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah ada.',
        ]);

        // Konversi nilai checkbox switch menjadi boolean true/false
        $validated['is_active'] = $request->boolean('is_active');
        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit untuk kategori yang dipilih.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    /**
     * Memperbarui data kategori yang sudah ada.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            // Abaikan ID kategori saat ini agar nama yang sama tidak dianggap duplikat
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah ada.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori secara aman (ditolak jika masih memiliki item menu).
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->menus()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data menu. Nonaktifkan kategori jika tidak ingin menampilkannya.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Mengubah status aktif/nonaktif kategori dengan satu klik tombol toggle.
     */
    public function toggleStatus(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', 'Status kategori berhasil diperbarui.');
    }
}
