<?php

namespace App\Http\Controllers;

use App\Models\Inbound;
use App\Models\Outbound;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    /**
     * Mengunduh laporan mutasi stok periode tertentu dalam format PDF.
     */
    public function print(Request $request): Response
    {
        $data = $this->buildReportData($request);

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Stok_'.$data['start'].'_sd_'.$data['end'].'.pdf');
    }

    /**
     * Mengunduh laporan mutasi stok periode tertentu dalam format Excel (.xls).
     */
    public function excel(Request $request): Response
    {
        $data = $this->buildReportData($request);

        return response()
            ->view('reports.excel', $data)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=Laporan_Stok_'.$data['start'].'_sd_'.$data['end'].'.xls');
    }

    /**
     * Menyusun data laporan: rekap mutasi per barang (stok awal, masuk, keluar, stok akhir)
     * serta rincian transaksi barang masuk dan keluar pada rentang tanggal yang dipilih.
     *
     * Stok awal periode dihitung mundur dari stok saat ini:
     * stok awal = stok sekarang - total masuk sejak tanggal awal + total keluar sejak tanggal awal.
     *
     * @return array{start: string, end: string, periode: string, tanggalCetak: string, dicetakOleh: string, products: Collection<int, Product>, inbounds: \Illuminate\Database\Eloquent\Collection<int, Inbound>, outbounds: \Illuminate\Database\Eloquent\Collection<int, Outbound>, totalMasuk: int, totalKeluar: int, jumlahKritis: int}
     */
    private function buildReportData(Request $request): array
    {
        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ], [
            'start_date.required' => 'Tanggal awal wajib diisi.',
            'end_date.required' => 'Tanggal akhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $start = Carbon::parse($request->start_date)->toDateString();
        $end = Carbon::parse($request->end_date)->toDateString();

        $inbounds = Inbound::with('product')
            ->whereDate('tanggal_masuk', '>=', $start)
            ->whereDate('tanggal_masuk', '<=', $end)
            ->orderBy('tanggal_masuk')
            ->get();

        $outbounds = Outbound::with('product')
            ->whereDate('tanggal_keluar', '>=', $start)
            ->whereDate('tanggal_keluar', '<=', $end)
            ->orderBy('tanggal_keluar')
            ->get();

        $masukSejakAwal = Inbound::whereDate('tanggal_masuk', '>=', $start)
            ->selectRaw('product_id, SUM(jumlah_masuk) as total')
            ->groupBy('product_id')
            ->pluck('total', 'product_id');

        $keluarSejakAwal = Outbound::whereDate('tanggal_keluar', '>=', $start)
            ->selectRaw('product_id, SUM(jumlah_keluar) as total')
            ->groupBy('product_id')
            ->pluck('total', 'product_id');

        $masukPeriode = $inbounds->groupBy('product_id')->map->sum('jumlah_masuk');
        $keluarPeriode = $outbounds->groupBy('product_id')->map->sum('jumlah_keluar');

        $products = Product::orderBy('nama_barang', 'ASC')->get()->map(function (Product $product) use ($masukSejakAwal, $keluarSejakAwal, $masukPeriode, $keluarPeriode) {
            $product->stok_awal = $product->stok
                - (int) ($masukSejakAwal[$product->id] ?? 0)
                + (int) ($keluarSejakAwal[$product->id] ?? 0);
            $product->total_masuk = (int) ($masukPeriode[$product->id] ?? 0);
            $product->total_keluar = (int) ($keluarPeriode[$product->id] ?? 0);
            $product->stok_akhir = $product->stok_awal + $product->total_masuk - $product->total_keluar;

            return $product;
        });

        return [
            'start' => $start,
            'end' => $end,
            'periode' => Carbon::parse($start)->translatedFormat('d F Y').' s.d. '.Carbon::parse($end)->translatedFormat('d F Y'),
            'tanggalCetak' => Carbon::now()->translatedFormat('d F Y H:i:s'),
            'dicetakOleh' => Auth::user()->name,
            'products' => $products,
            'inbounds' => $inbounds,
            'outbounds' => $outbounds,
            'totalMasuk' => (int) $inbounds->sum('jumlah_masuk'),
            'totalKeluar' => (int) $outbounds->sum('jumlah_keluar'),
            'jumlahKritis' => $products->filter(fn (Product $product) => $product->stok_akhir <= $product->stok_minimal)->count(),
        ];
    }
}
