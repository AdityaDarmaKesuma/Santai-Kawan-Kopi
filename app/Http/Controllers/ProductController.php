<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Menampilkan daftar barang
    public function index()
    {
        $products = Product::orderBy('nama_barang')->get();

        return view('products.index', compact('products'));
    }

    // 2. Menampilkan form tambah barang
    public function create()
    {
        // Mengambil semua data kategori dari database
        $categories = Category::orderBy('nama_kategori', 'ASC')->get();

        // Mengirim data $categories ke halaman create
        return view('products.create', compact('categories'));
    }

    // 3. Menyimpan data barang baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:products,kode_barang',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
        ], [
            'kode_barang.unique' => 'Kode barang sudah digunakan, silakan gunakan kode lain.',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Data bahan baku berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit barang
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // Mengambil semua data kategori dari database
        $categories = Category::orderBy('nama_kategori', 'ASC')->get();

        // Mengirim data product dan categories ke halaman edit
        return view('products.edit', compact('product', 'categories'));
    }

    // 5. Menyimpan pembaruan data barang
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'kode_barang' => 'required|unique:products,kode_barang,'.$product->id,
            'nama_barang' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Data bahan baku berhasil diperbarui!');
    }

    // 6. Menghapus data barang
    public function destroy(Product $product)
    {
        // Bahan baku yang sudah punya riwayat transaksi tidak dihapus agar laporan tetap utuh
        if ($product->inbounds()->exists() || $product->outbounds()->exists()) {
            return back()->with('error', "{$product->nama_barang} sudah memiliki riwayat transaksi sehingga tidak dapat dihapus agar laporan stok tetap utuh.");
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Data bahan baku berhasil dihapus!');
    }
}
