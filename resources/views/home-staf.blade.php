@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<x-page-header title="Halo, {{ Auth::user()->name }}" subtitle="Apa yang ingin Anda catat hari ini?" />

<!-- Tombol Aksi Cepat -->
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <a href="{{ route('inbounds.create') }}" class="action-tile">
            <span class="tile-icon bg-success-subtle text-success"><i class="fas fa-arrow-down"></i></span>
            <span>
                <span class="tile-title d-block">Catat Barang Masuk</span>
                <span class="tile-desc d-block">Barang datang dari supplier</span>
            </span>
            <i class="fas fa-chevron-right ms-auto text-body-secondary"></i>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('outbounds.create') }}" class="action-tile">
            <span class="tile-icon bg-primary-subtle text-primary"><i class="fas fa-arrow-up"></i></span>
            <span>
                <span class="tile-title d-block">Catat Barang Keluar</span>
                <span class="tile-desc d-block">Pemakaian bahan baku di bar</span>
            </span>
            <i class="fas fa-chevron-right ms-auto text-body-secondary"></i>
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        @include('partials.restock-card')
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Catatan Saya Hari Ini</span>
                <span class="badge text-bg-secondary">{{ $transaksiHariIni->count() }} transaksi</span>
            </div>
            @if($transaksiHariIni->isEmpty())
                <div class="card-body">
                    <x-empty-state icon="fa-clipboard" message="Anda belum mencatat transaksi hari ini." />
                </div>
            @else
                @include('partials.transaction-list', ['transaksi' => $transaksiHariIni, 'showUser' => false])
            @endif
        </div>
    </div>
</div>
@endsection
