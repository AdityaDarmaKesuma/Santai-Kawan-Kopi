@extends('layouts.app')

@section('title', 'Catat Barang Masuk')

@section('content')
<x-page-header title="Catat Barang Masuk" subtitle="Stok bahan baku akan bertambah otomatis setelah disimpan.">
    <a href="{{ route('inbounds.index') }}" class="btn btn-light border"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
</x-page-header>

@include('partials.stock-transaction-form', [
    'mode' => 'masuk',
    'action' => route('inbounds.store'),
    'cancelUrl' => route('inbounds.index'),
])
@endsection
