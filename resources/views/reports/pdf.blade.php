<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok - Santai Kawan Kopi</title>
    <style>
        /* CSS Khusus untuk rendering kertas PDF */
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #0a1128; padding-bottom: 12px; margin-bottom: 16px; }

        /* Menggunakan public_path() agar DomPDF bisa membaca file gambar lokal di Laravel */
        .header img { width: 60px; margin-bottom: 8px; }

        .title { font-size: 18px; font-weight: bold; color: #0a1128; margin: 0; letter-spacing: 1px; }
        .subtitle { font-size: 12px; color: #c2510f; margin-top: 5px; font-weight: bold; text-transform: uppercase; }

        .info-section { margin-bottom: 12px; font-size: 11px; }
        .info-section td { border: none; padding: 2px; }

        .section-title { font-size: 12px; font-weight: bold; color: #0a1128; margin: 14px 0 6px; text-transform: uppercase; }

        table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data th, table.data td { border: 1px solid #bdc3c7; padding: 6px 7px; text-align: left; }
        table.data th { background-color: #0f1b33; color: #ffffff; text-transform: uppercase; font-size: 9px; }
        table.data tr:nth-child(even) { background-color: #f8f9fa; }
        table.data tfoot td { background-color: #eef1f5; font-weight: bold; }

        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .fw-bold { font-weight: bold; }
        .text-muted { color: #7f8c8d; }

        .status-habis { color: #dc2626; font-weight: bold; }
        .status-menipis { color: #b45309; font-weight: bold; }
        .status-aman { color: #15803d; font-weight: bold; }

        .summary { width: 100%; margin-bottom: 12px; border-collapse: separate; border-spacing: 6px 0; }
        .summary td { border: 1px solid #e2e8f0; background: #f8fafc; padding: 8px; text-align: center; width: 25%; }
        .summary .angka { font-size: 16px; font-weight: bold; color: #0a1128; }
        .summary .label { font-size: 9px; color: #7f8c8d; text-transform: uppercase; }

        /* Margin bawah halaman memberi ruang untuk footer agar tidak menimpa isi tabel */
        @page { margin: 36px 36px 60px 36px; }
        .footer { position: fixed; bottom: -40px; left: 0px; right: 0px; height: 30px; text-align: right; font-size: 9px; color: #7f8c8d; font-style: italic; border-top: 1px solid #ecf0f1; padding-top: 10px; }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        <div class="title">SANTAI KAWAN KOPI YOGYAKARTA</div>
        <div class="subtitle">Laporan Rekapitulasi Mutasi Stok Bahan Baku</div>
    </div>

    <!-- Informasi Laporan -->
    <div class="info-section">
        <table>
            <tr><td width="90"><strong>Periode</strong></td><td>: {{ $periode }}</td></tr>
            <tr><td><strong>Tanggal Cetak</strong></td><td>: {{ $tanggalCetak }}</td></tr>
            <tr><td><strong>Dicetak Oleh</strong></td><td>: {{ $dicetakOleh }}</td></tr>
        </table>
    </div>

    <!-- Ringkasan -->
    <table class="summary">
        <tr>
            <td><div class="angka">{{ $products->count() }}</div><div class="label">Jenis Bahan Baku</div></td>
            <td><div class="angka">{{ $inbounds->count() }} <span class="text-muted" style="font-size: 10px;">({{ $totalMasuk }} unit)</span></div><div class="label">Transaksi Barang Masuk</div></td>
            <td><div class="angka">{{ $outbounds->count() }} <span class="text-muted" style="font-size: 10px;">({{ $totalKeluar }} unit)</span></div><div class="label">Transaksi Barang Keluar</div></td>
            <td><div class="angka" style="color: #e74c3c;">{{ $jumlahKritis }}</div><div class="label">Perlu Restok (Menipis/Habis)</div></td>
        </tr>
    </table>

    <!-- 1. Rekap Mutasi Stok -->
    <div class="section-title">1. Rekapitulasi Mutasi Stok per Bahan Baku</div>
    <table class="data">
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="10%">Kode</th>
                <th width="22%">Nama Bahan Baku</th>
                <th width="12%">Kategori</th>
                <th class="text-center" width="10%">Stok Awal</th>
                <th class="text-center" width="10%">Masuk</th>
                <th class="text-center" width="10%">Keluar</th>
                <th class="text-center" width="10%">Stok Akhir</th>
                <th class="text-center" width="8%">Stok Min.</th>
                <th class="text-center" width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="fw-bold">{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori }}</td>
                <td class="text-center">{{ $item->stok_awal }} {{ $item->satuan }}</td>
                <td class="text-center">{{ $item->total_masuk }}</td>
                <td class="text-center">{{ $item->total_keluar }}</td>
                <td class="text-center fw-bold">{{ $item->stok_akhir }} {{ $item->satuan }}</td>
                <td class="text-center">{{ $item->stok_minimal }}</td>
                <td class="text-center">
                    @php($status = \App\Models\Product::statusFor($item->stok_akhir, $item->stok_minimal))
                    <span class="status-{{ $status['key'] }}">{{ strtoupper($status['label']) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="10" class="text-center text-muted">Belum ada data bahan baku.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 2. Rincian Barang Masuk -->
    <div class="section-title">2. Rincian Barang Masuk</div>
    <table class="data">
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="13%">Tanggal</th>
                <th width="25%">Nama Bahan Baku</th>
                <th width="20%">Supplier</th>
                <th class="text-center" width="12%">Jumlah</th>
                <th width="26%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inbounds as $index => $in)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($in->tanggal_masuk)->translatedFormat('d M Y') }}</td>
                <td>{{ $in->product->nama_barang ?? '-' }}</td>
                <td>{{ $in->supplier ?? '-' }}</td>
                <td class="text-center">{{ $in->jumlah_masuk }} {{ $in->product->satuan ?? '' }}</td>
                <td>{{ $in->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Tidak ada barang masuk pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- 3. Rincian Barang Keluar -->
    <div class="section-title">3. Rincian Barang Keluar</div>
    <table class="data">
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="13%">Tanggal</th>
                <th width="33%">Nama Bahan Baku</th>
                <th class="text-center" width="12%">Jumlah</th>
                <th width="38%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($outbounds as $index => $out)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($out->tanggal_keluar)->translatedFormat('d M Y') }}</td>
                <td>{{ $out->product->nama_barang ?? '-' }}</td>
                <td class="text-center">{{ $out->jumlah_keluar }} {{ $out->product->satuan ?? '' }}</td>
                <td>{{ $out->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">Tidak ada barang keluar pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- Catatan Kaki Bawah Kertas -->
    <div class="footer">
        Dokumen ini digenerate secara otomatis oleh Sistem Manajemen Stok Santai Kawan Kopi pada {{ \Carbon\Carbon::now()->format('d-m-Y H:i:s') }}
    </div>
</body>
</html>
