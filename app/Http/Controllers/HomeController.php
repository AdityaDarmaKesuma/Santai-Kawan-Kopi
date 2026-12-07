<?php

namespace App\Http\Controllers;

use App\Models\Inbound;
use App\Models\Outbound;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Dashboard dibedakan per peran:
     * - Owner: ringkasan statistik, stok perlu restok, grafik tren, dan transaksi terbaru.
     * - Staf: tombol cepat pencatatan transaksi, stok perlu restok, dan catatan staf hari ini.
     */
    public function index(): View
    {
        $user = Auth::user();

        $daftarStokMenipis = Product::perluRestok()->orderBy('stok')->orderBy('nama_barang')->get();

        if ($user->role !== 'owner') {
            $transaksiHariIni = $this->latestTransactions(
                Inbound::with(['product', 'user'])->where('user_id', $user->id)->whereDate('tanggal_masuk', today()),
                Outbound::with(['product', 'user'])->where('user_id', $user->id)->whereDate('tanggal_keluar', today()),
                20,
            );

            return view('home-staf', compact('daftarStokMenipis', 'transaksiHariIni'));
        }

        $awalBulan = Carbon::now()->startOfMonth();

        $statistik = [
            'totalProduk' => Product::count(),
            'masukBulanIni' => (int) Inbound::whereDate('tanggal_masuk', '>=', $awalBulan)->sum('jumlah_masuk'),
            'keluarBulanIni' => (int) Outbound::whereDate('tanggal_keluar', '>=', $awalBulan)->sum('jumlah_keluar'),
            'perluRestok' => $daftarStokMenipis->count(),
        ];

        // Grafik 7 hari terakhir
        $grafik = ['labels' => [], 'masuk' => [], 'keluar' => []];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);
            $grafik['labels'][] = $tanggal->isoFormat('ddd, D MMM');
            $grafik['masuk'][] = (int) Inbound::whereDate('tanggal_masuk', $tanggal->toDateString())->sum('jumlah_masuk');
            $grafik['keluar'][] = (int) Outbound::whereDate('tanggal_keluar', $tanggal->toDateString())->sum('jumlah_keluar');
        }

        $transaksiTerbaru = $this->latestTransactions(
            Inbound::with(['product', 'user']),
            Outbound::with(['product', 'user']),
            6,
        );

        return view('home', compact('statistik', 'daftarStokMenipis', 'grafik', 'transaksiTerbaru'));
    }

    /**
     * Menggabungkan transaksi masuk & keluar menjadi satu daftar terurut terbaru.
     *
     * @param  Builder<Inbound>  $inboundQuery
     * @param  Builder<Outbound>  $outboundQuery
     * @return Collection<int, array{jenis: string, nama: string, jumlah: int, satuan: string, waktu: Carbon, oleh: string|null, keterangan: string|null}>
     */
    private function latestTransactions($inboundQuery, $outboundQuery, int $limit): Collection
    {
        $masuk = $inboundQuery->latest()->take($limit)->get()->map(fn (Inbound $item) => [
            'jenis' => 'masuk',
            'nama' => $item->product->nama_barang ?? '-',
            'jumlah' => (int) $item->jumlah_masuk,
            'satuan' => $item->product->satuan ?? '',
            'waktu' => $item->created_at,
            'oleh' => $item->user->name ?? null,
            'keterangan' => $item->supplier,
        ]);

        $keluar = $outboundQuery->latest()->take($limit)->get()->map(fn (Outbound $item) => [
            'jenis' => 'keluar',
            'nama' => $item->product->nama_barang ?? '-',
            'jumlah' => (int) $item->jumlah_keluar,
            'satuan' => $item->product->satuan ?? '',
            'waktu' => $item->created_at,
            'oleh' => $item->user->name ?? null,
            'keterangan' => $item->keterangan,
        ]);

        return $masuk->concat($keluar)->sortByDesc('waktu')->take($limit)->values();
    }
}
