@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')
<x-page-header title="Tambah Bahan Baku" subtitle="Daftarkan bahan baku baru beserta batas stok minimalnya.">
    <a href="{{ route('products.index') }}" class="btn btn-light border"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
</x-page-header>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            @include('products._form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
