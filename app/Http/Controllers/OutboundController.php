<?php

namespace App\Http\Controllers;

use App\Models\Outbound;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OutboundController extends Controller
{
    public function index(): View
    {
        $outbounds = Outbound::with(['product', 'user'])->latest()->get();

        return view('outbounds.index', compact('outbounds'));
    }

    public function create(): View
    {
        $products = Product::orderBy('nama_barang', 'ASC')->get();

        return view('outbounds.create', compact('products'));
    }

    /**
     * Mencatat barang keluar dan mengurangi stok. Ditolak bila stok tidak cukup.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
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

            if ($product->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tidak cukup! Sisa stok saat ini: {$product->stok} {$product->satuan}.",
                ]);
            }

            Outbound::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'jumlah_keluar' => $validated['jumlah'],
                'tanggal_keluar' => now(),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $product->decrement('stok', $validated['jumlah']);

            return $product;
        });

        $message = "Barang keluar dicatat: −{$validated['jumlah']} {$product->satuan} {$product->nama_barang}. Sisa stok {$product->stok} {$product->satuan}.";

        if ($request->boolean('catat_lagi')) {
            return redirect()->route('outbounds.create')->with('success', $message);
        }

        return redirect()->route('outbounds.index')->with('success', $message);
    }
}
