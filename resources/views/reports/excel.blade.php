<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Excel</title>
</head>
<body>
    <h2>Laporan Mutasi Stok - Santai Kawan Kopi Yogyakarta</h2>
    <p>Periode: {{ $periode }}</p>
    <p>Tanggal Cetak: {{ $tanggalCetak }} | Dicetak Oleh: {{ $dicetakOleh }}</p>

    <!-- Tabel Rekap Mutasi -->
    <h3>1. Rekapitulasi Mutasi Stok per Bahan Baku</h3>
    <table border="1">
        <thead>
            <tr style="background-color: #c2510f; color: white;">
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Stok Awal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Stok Akhir</th>
                <th>Stok Minimal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->stok_awal }}</td>
                <td>{{ $item->total_masuk }}</td>
                <td>{{ $item->total_keluar }}</td>
                <td>{{ $item->stok_akhir }}</td>
                <td>{{ $item->stok_minimal }}</td>
                <td>{{ strtoupper(\App\Models\Product::statusFor($item->stok_akhir, $item->stok_minimal)['label']) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>

    <!-- Tabel Barang Masuk -->
    <h3>2. Rincian Barang Masuk</h3>
    <table border="1">
        <thead>
            <tr style="background-color: #198754; color: white;">
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th>Jumlah Masuk</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inbounds as $index => $in)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($in->tanggal_masuk)->format('Y-m-d') }}</td>
                <td>{{ $in->product->nama_barang ?? '-' }}</td>
                <td>{{ $in->supplier ?? '-' }}</td>
                <td>{{ $in->jumlah_masuk }}</td>
                <td>{{ $in->keterangan }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4"><strong>Total</strong></td>
                <td><strong>{{ $totalMasuk }}</strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <!-- Tabel Barang Keluar -->
    <h3>3. Rincian Barang Keluar</h3>
    <table border="1">
        <thead>
            <tr style="background-color: #dc3545; color: white;">
                <th>No</th>
                <th>Tanggal Keluar</th>
                <th>Nama Barang</th>
                <th>Jumlah Keluar</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($outbounds as $index => $out)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($out->tanggal_keluar)->format('Y-m-d') }}</td>
                <td>{{ $out->product->nama_barang ?? '-' }}</td>
                <td>{{ $out->jumlah_keluar }}</td>
                <td>{{ $out->keterangan }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>{{ $totalKeluar }}</strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
