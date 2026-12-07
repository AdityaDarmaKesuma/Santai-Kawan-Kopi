@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<x-page-header title="Kategori" subtitle="Kelompok bahan baku, misalnya Biji Kopi, Susu, atau Sirup.">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus me-1"></i> Tambah Kategori
    </button>
</x-page-header>

<div class="card">
    @if($categories->isEmpty())
        <div class="card-body">
            <x-empty-state icon="fa-tags" message="Belum ada kategori.">
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah kategori</button>
            </x-empty-state>
        </div>
    @else
        <ul class="list-group list-group-flush">
            @foreach($categories as $item)
            <li class="list-group-item d-flex align-items-center gap-3 py-3">
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-semibold">{{ $item->nama_kategori }}</div>
                    <div class="small text-body-secondary">{{ $item->deskripsi ?: 'Tanpa deskripsi' }}</div>
                </div>
                <span class="badge bg-secondary-subtle text-secondary-emphasis text-nowrap">{{ $jumlahBarang[$item->nama_kategori] ?? 0 }} bahan baku</span>
                <div class="text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}" title="Ubah" aria-label="Ubah {{ $item->nama_kategori }}">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form action="{{ route('categories.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm="Hapus kategori {{ $item->nama_kategori }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Hapus" aria-label="Hapus {{ $item->nama_kategori }}"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
    @endif
</div>

<!-- Modal Ubah -->
@foreach($categories as $item)
<div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-labelledby="judulEdit{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('categories.update', $item->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-header">
                <h2 class="modal-title h5" id="judulEdit{{ $item->id }}">Ubah Kategori</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <x-form-errors :bag="'edit'.$item->id" class="mb-3" />
                @php($hasError = $errors->getBag('edit'.$item->id)->any())
                <div class="mb-3">
                    <label class="form-label" for="nama{{ $item->id }}">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="nama{{ $item->id }}" name="nama_kategori" class="form-control" value="{{ $hasError ? old('nama_kategori') : $item->nama_kategori }}" required>
                    <div class="form-hint mt-1">Nama kategori pada bahan baku terkait ikut diperbarui.</div>
                </div>
                <div>
                    <label class="form-label" for="deskripsi{{ $item->id }}">Deskripsi <span class="text-body-secondary fw-normal">(opsional)</span></label>
                    <textarea id="deskripsi{{ $item->id }}" name="deskripsi" class="form-control" rows="3">{{ $hasError ? old('deskripsi') : $item->deskripsi }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="judulTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="judulTambah">Tambah Kategori</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <x-form-errors bag="tambah" class="mb-3" />
                <div class="mb-3">
                    <label class="form-label" for="namaBaru">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="namaBaru" name="nama_kategori" class="form-control" value="{{ $errors->getBag('tambah')->any() ? old('nama_kategori') : '' }}" placeholder="Contoh: Biji Kopi" required>
                </div>
                <div>
                    <label class="form-label" for="deskripsiBaru">Deskripsi <span class="text-body-secondary fw-normal">(opsional)</span></label>
                    <textarea id="deskripsiBaru" name="deskripsi" class="form-control" rows="3" placeholder="Keterangan singkat kategori">{{ $errors->getBag('tambah')->any() ? old('deskripsi') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Buka kembali modal yang gagal divalidasi
    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->getBag('tambah')->any())
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambah')).show();
        @endif
        @foreach($categories as $item)
            @if($errors->getBag('edit'.$item->id)->any())
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEdit{{ $item->id }}')).show();
            @endif
        @endforeach
    });
</script>
@endpush
