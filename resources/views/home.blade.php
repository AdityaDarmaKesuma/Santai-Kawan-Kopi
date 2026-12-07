@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<x-page-header title="Dashboard" subtitle="Ringkasan pergerakan stok bahan baku Santai Kawan Kopi.">
    <a href="{{ route('inbounds.create') }}" class="btn btn-outline-success"><i class="fas fa-arrow-down me-1"></i> Catat Masuk</a>
    <a href="{{ route('outbounds.create') }}" class="btn btn-primary"><i class="fas fa-arrow-up me-1"></i> Catat Keluar</a>
</x-page-header>

<!-- Kartu Statistik -->
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="card h-100"><div class="card-body stat-card">
            <span class="stat-icon bg-secondary-subtle text-secondary-emphasis"><i class="fas fa-box"></i></span>
            <div>
                <div class="stat-label">Jenis Bahan Baku</div>
                <div class="stat-value">{{ $statistik['totalProduk'] }}</div>
            </div>
        </div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card h-100"><div class="card-body stat-card">
            <span class="stat-icon bg-success-subtle text-success"><i class="fas fa-arrow-down"></i></span>
            <div>
                <div class="stat-label">Masuk Bulan Ini</div>
                <div class="stat-value">{{ $statistik['masukBulanIni'] }} <span class="fs-6 fw-normal text-body-secondary">unit</span></div>
            </div>
        </div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card h-100"><div class="card-body stat-card">
            <span class="stat-icon bg-primary-subtle text-primary"><i class="fas fa-arrow-up"></i></span>
            <div>
                <div class="stat-label">Keluar Bulan Ini</div>
                <div class="stat-value">{{ $statistik['keluarBulanIni'] }} <span class="fs-6 fw-normal text-body-secondary">unit</span></div>
            </div>
        </div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card h-100 {{ $statistik['perluRestok'] > 0 ? 'border-danger' : '' }}"><div class="card-body stat-card">
            <span class="stat-icon {{ $statistik['perluRestok'] > 0 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}"><i class="fas fa-triangle-exclamation"></i></span>
            <div>
                <div class="stat-label">Perlu Restok</div>
                <div class="stat-value {{ $statistik['perluRestok'] > 0 ? 'text-danger' : '' }}">{{ $statistik['perluRestok'] }}</div>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <!-- Grafik -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Tren Transaksi 7 Hari Terakhir</div>
            <div class="card-body">
                <div style="height: 280px;">
                    <canvas id="trendChart" data-chart='@json($grafik)' aria-label="Grafik jumlah barang masuk dan keluar 7 hari terakhir" role="img"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Perlu Restok -->
    <div class="col-lg-5">
        @include('partials.restock-card')
    </div>
</div>

<!-- Transaksi Terbaru -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Transaksi Terbaru</span>
        <div class="d-flex gap-3 small fw-normal">
            <a href="{{ route('inbounds.index') }}">Riwayat masuk</a>
            <a href="{{ route('outbounds.index') }}">Riwayat keluar</a>
        </div>
    </div>
    @if($transaksiTerbaru->isEmpty())
        <div class="card-body">
            <x-empty-state icon="fa-clock-rotate-left" message="Belum ada transaksi yang tercatat." />
        </div>
    @else
        @include('partials.transaction-list', ['transaksi' => $transaksiTerbaru, 'showUser' => true])
    @endif
</div>
@endsection
