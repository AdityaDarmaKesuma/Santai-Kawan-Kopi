@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
<x-page-header title="Laporan Stok" subtitle="Unduh rekap mutasi stok (stok awal, masuk, keluar, stok akhir) untuk periode tertentu." />

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <x-form-errors class="mb-4" />

                <form method="POST" id="reportForm">
                    @csrf

                    <label class="form-label">Pilih cepat</label>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-range="{{ now()->startOfMonth()->toDateString() }}|{{ now()->toDateString() }}">Bulan ini</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-range="{{ now()->subMonthNoOverflow()->startOfMonth()->toDateString() }}|{{ now()->subMonthNoOverflow()->endOfMonth()->toDateString() }}">Bulan lalu</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-range="{{ now()->subDays(6)->toDateString() }}|{{ now()->toDateString() }}">7 hari terakhir</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-range="{{ now()->toDateString() }}|{{ now()->toDateString() }}">Hari ini</button>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="start_date" class="form-label">Dari Tanggal</label>
                            <input type="date" id="start_date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', now()->startOfMonth()->toDateString()) }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="end_date" class="form-label">Sampai Tanggal</label>
                            <input type="date" id="end_date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', now()->toDateString()) }}" required>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="submit" formaction="{{ route('reports.print') }}" class="btn btn-primary flex-fill">
                            <i class="fas fa-file-pdf me-1"></i> Unduh PDF
                        </button>
                        <button type="submit" formaction="{{ route('reports.excel') }}" class="btn btn-outline-success flex-fill">
                            <i class="fas fa-file-excel me-1"></i> Unduh Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Isi Laporan</div>
            <div class="card-body">
                <ol class="mb-0 ps-3 text-body-secondary">
                    <li class="mb-2"><strong class="text-body">Rekap mutasi per bahan baku</strong> – stok awal, total masuk, total keluar, stok akhir, dan status (Aman/Menipis/Habis).</li>
                    <li class="mb-2"><strong class="text-body">Rincian barang masuk</strong> – tanggal, supplier, dan jumlah.</li>
                    <li><strong class="text-body">Rincian barang keluar</strong> – tanggal, jumlah, dan keterangan pemakaian.</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-range]').forEach(function (button) {
            button.addEventListener('click', function () {
                const [start, end] = button.dataset.range.split('|');
                document.getElementById('start_date').value = start;
                document.getElementById('end_date').value = end;
            });
        });
    });
</script>
@endpush
