@extends('layouts.app')

@section('title', 'Ubah Bahan Baku')

@section('content')
<x-page-header title="Ubah Bahan Baku" subtitle="{{ $product->kode_barang }} – {{ $product->nama_barang }}">
    <a href="{{ route('products.index') }}" class="btn btn-light border"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
</x-page-header>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('products._form', ['product' => $product])
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
