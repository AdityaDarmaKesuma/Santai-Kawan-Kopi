@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('content')
<x-page-header title="Bahan Baku" subtitle="Data master bahan baku beserta sisa stok dan statusnya.">
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Bahan Baku</a>
</x-page-header>

<!-- Keterangan status -->
<div class="d-flex flex-wrap gap-3 small text-body-secondary mb-3">
    <span><span class="badge text-bg-success me-1">Aman</span> di atas stok minimal</span>
    <span><span class="badge text-bg-warning me-1">Menipis</span> sama dengan/di bawah stok minimal</span>
    <span><span class="badge text-bg-danger me-1">Habis</span> stok 0</span>
</div>

<div class="card">
    @if($products->isEmpty())
        <div class="card-body">
            <x-empty-state icon="fa-box-open" message="Belum ada bahan baku yang terdaftar.">
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Tambah bahan baku</a>
            </x-empty-state>
        </div>
    @else
        <!-- Tabel (tablet & desktop) -->
        <div class="card-body d-none d-md-block">
            <div class="table-responsive">
                <table class="table table-hover" data-table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Bahan Baku</th>
                            <th>Kategori</th>
                            <th class="text-center">Sisa Stok</th>
                            <th class="text-center">Stok Min.</th>
                            <th class="text-end no-sort">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $item)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $item->kode_barang }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $item->kategori }}</span></td>
                            <td class="text-center" data-order="{{ $item->stok }}"><x-stock-badge :stok="$item->stok" :minimal="$item->stok_minimal" :satuan="$item->satuan" /></td>
                            <td class="text-center text-body-secondary text-nowrap">{{ $item->stok_minimal }} {{ $item->satuan }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('products.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="tooltip" title="Ubah" aria-label="Ubah {{ $item->nama_barang }}"><i class="fas fa-pen"></i></a>
                                <form action="{{ route('products.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm="Hapus {{ $item->nama_barang }}?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" data-bs-toggle="tooltip" title="Hapus" aria-label="Hapus {{ $item->nama_barang }}"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar (HP) -->
        <div class="card-body d-md-none mobile-list py-1">
            @foreach($products as $item)
            <div class="mobile-item">
                <div class="d-flex justify-content-between gap-3">
                    <div class="min-w-0">
                        <div class="fw-semibold">{{ $item->nama_barang }}</div>
                        <div class="item-meta">{{ $item->kode_barang }} · {{ $item->kategori }} · Min. {{ $item->stok_minimal }} {{ $item->satuan }}</div>
                    </div>
                    <x-stock-badge :stok="$item->stok" :minimal="$item->stok_minimal" :satuan="$item->satuan" class="align-self-start" />
                </div>
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('products.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen me-1"></i> Ubah</a>
                    <form action="{{ route('products.destroy', $item->id) }}" method="POST" data-confirm="Hapus {{ $item->nama_barang }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i> Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
