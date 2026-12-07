@extends('layouts.app')

@section('title', 'Catat Barang Keluar')

@section('content')
<x-page-header title="Catat Barang Keluar" subtitle="Stok bahan baku akan berkurang otomatis setelah disimpan.">
    <a href="{{ route('outbounds.index') }}" class="btn btn-light border"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
</x-page-header>

@include('partials.stock-transaction-form', [
    'mode' => 'keluar',
    'action' => route('outbounds.store'),
    'cancelUrl' => route('outbounds.index'),
])
@endsection
