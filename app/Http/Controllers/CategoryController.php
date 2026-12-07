<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('nama_kategori')->get();
        $jumlahBarang = Product::selectRaw('kategori, COUNT(*) as total')->groupBy('kategori')->pluck('total', 'kategori');

        return view('categories.index', compact('categories', 'jumlahBarang'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('tambah', [
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:categories,nama_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], ['nama_kategori.unique' => 'Nama kategori ini sudah ada.']);

        Category::create($validated);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Memperbarui kategori. Nama kategori pada bahan baku ikut diperbarui
     * karena tabel products menyimpan nama kategori sebagai teks.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validateWithBag('edit'.$category->id, [
            'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('categories', 'nama_kategori')->ignore($category->id)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], ['nama_kategori.unique' => 'Nama kategori ini sudah ada.']);

        DB::transaction(function () use ($category, $validated) {
            Product::where('kategori', $category->nama_kategori)->update(['kategori' => $validated['nama_kategori']]);
            $category->update($validated);
        });

        return back()->with('success', 'Data kategori berhasil diperbarui!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $dipakai = Product::where('kategori', $category->nama_kategori)->count();

        if ($dipakai > 0) {
            return back()->with('error', "Kategori {$category->nama_kategori} masih dipakai oleh {$dipakai} bahan baku sehingga tidak dapat dihapus.");
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
