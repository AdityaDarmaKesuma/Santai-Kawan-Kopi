<?php

namespace App\Http\Controllers;

use App\Models\Inbound;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InboundController extends Controller
{
    public function index(): View
    {
        $inbounds = Inbound::with(['product', 'user'])->latest()->get();

        return view('inbounds.index', compact('inbounds'));
    }

    public function create(): View
    {
        $products = Product::orderBy('nama_barang', 'ASC')->get();

        return view('inbounds.create', compact('products'));
    }

    /**
     * Mencatat barang masuk dan menambah stok bahan baku secara otomatis.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'supplier' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'product_id.required' => 'Pilih bahan baku terlebih dahulu.',
            'jumlah.required' => 'Jumlah barang harus diisi!',
            'jumlah.integer' => 'Jumlah barang harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah barang tidak valid, harus lebih dari 0.',
        ]);

        $product = DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            Inbound::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'jumlah_masuk' => $validated['jumlah'],
                'tanggal_masuk' => now(),
                'supplier' => $validated['supplier'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $product->increment('stok', $validated['jumlah']);

            return $product;
        });

        $message = "Barang masuk dicatat: +{$validated['jumlah']} {$product->satuan} {$product->nama_barang}. Stok sekarang {$product->stok} {$product->satuan}.";

        if ($request->boolean('catat_lagi')) {
            return redirect()->route('inbounds.create')->with('success', $message);
        }

        return redirect()->route('inbounds.index')->with('success', $message);
    }
}
