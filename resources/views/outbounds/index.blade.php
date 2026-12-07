@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<x-page-header title="Barang Keluar" subtitle="Riwayat pemakaian bahan baku untuk operasional kedai.">
    <a href="{{ route('outbounds.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Catat Barang Keluar</a>
</x-page-header>

<div class="card">
    @if($outbounds->isEmpty())
        <div class="card-body">
            <x-empty-state icon="fa-arrow-up" message="Belum ada barang keluar yang tercatat.">
                <a href="{{ route('outbounds.create') }}" class="btn btn-primary btn-sm">Catat sekarang</a>
            </x-empty-state>
        </div>
    @else
        <!-- Tampilan tabel (tablet & desktop) -->
        <div class="card-body d-none d-md-block">
            <div class="table-responsive">
                <table class="table table-hover" data-table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Bahan Baku</th>
                            <th class="text-end">Jumlah</th>
                            <th>Dicatat Oleh</th>
                            <th class="no-sort">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($outbounds as $item)
                        <tr>
                            <td class="text-nowrap" data-order="{{ $item->created_at?->timestamp }}">{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td><span class="fw-semibold">{{ $item->product->nama_barang ?? '(dihapus)' }}</span><div class="small text-body-secondary">{{ $item->product->kode_barang ?? '' }}</div></td>
                            <td class="text-end fw-semibold text-primary text-nowrap">−{{ $item->jumlah_keluar }} {{ $item->product->satuan ?? '' }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td class="text-body-secondary">{{ $item->keterangan ?: '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tampilan daftar (HP) -->
        <div class="card-body d-md-none mobile-list py-1">
            @foreach($outbounds->take(50) as $item)
            <div class="mobile-item d-flex justify-content-between gap-3">
                <div class="min-w-0">
                    <div class="fw-semibold">{{ $item->product->nama_barang ?? '(dihapus)' }}</div>
                    <div class="item-meta">{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</div>
                    <div class="item-meta">Oleh {{ $item->user->name ?? '-' }}@if($item->keterangan) · {{ $item->keterangan }}@endif</div>
                </div>
                <div class="fw-bold text-primary text-nowrap">−{{ $item->jumlah_keluar }} {{ $item->product->satuan ?? '' }}</div>
            </div>
            @endforeach
            @if($outbounds->count() > 50)
                <p class="small text-body-secondary text-center mt-2 mb-2">Menampilkan 50 transaksi terbaru. Buka di layar lebar untuk riwayat lengkap.</p>
            @endif
        </div>
    @endif
</div>
@endsection
