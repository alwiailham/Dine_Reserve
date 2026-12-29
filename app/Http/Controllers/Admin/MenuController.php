<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Controller CRUD Katalog Menu beserta upload & penghapusan file gambar di storage Laravel.
 */
class MenuController extends Controller
{
    /**
     * Menampilkan seluruh daftar menu beserta relasi kategorinya.
     */
    public function index(): View
    {
        $menus = Menu::with('category')->latest()->get();

        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Menampilkan formulir tambah menu baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menus.form', [
            'menu' => new Menu(['availability' => Menu::AVAILABILITY_AVAILABLE]),
            'categories' => $categories,
        ]);
    }

    /**
     * Memvalidasi, menyimpan file gambar (jika ada), dan menambahkan data menu baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'availability' => ['required', 'in:available,unavailable'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
            'image.image' => 'File harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        // Simpan gambar dengan nama acak unik di storage/app/public/menus agar tidak bentrok
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu menu di panel admin.
     */
    public function show(Menu $menu): View
    {
        $menu->load('category');

        return view('admin.menus.show', compact('menu'));
    }

    /**
     * Menampilkan formulir edit untuk menu yang dipilih.
     */
    public function edit(Menu $menu): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menus.form', compact('menu', 'categories'));
    }

    /**
     * Memperbarui data menu dan mengganti file gambar lama jika ada gambar baru diunggah.
     */
    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'availability' => ['required', 'in:available,unavailable'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        // Jika admin mengunggah gambar baru, hapus gambar lokal lama agar tidak menumpuk di storage
        if ($request->hasFile('image')) {
            $this->deleteLocalImage($menu->image);
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Menghapus menu beserta file gambar lokalnya (jika bukan URL eksternal).
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        $this->deleteLocalImage($menu->image);
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Helper internal untuk menghapus file gambar lokal di disk public.
     */
    private function deleteLocalImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
            Storage::disk('public')->delete($path);
        }
    }
}
