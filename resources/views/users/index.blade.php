@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<x-page-header title="Kelola Pengguna" subtitle="Buat dan atur akun login untuk Owner dan Staf Barista.">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-user-plus me-1"></i> Tambah Pengguna
    </button>
</x-page-header>

<div class="card">
    <ul class="list-group list-group-flush">
        @foreach($users as $item)
        @php($initials = collect(explode(' ', $item->name))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode(''))
        <li class="list-group-item d-flex flex-wrap align-items-center gap-3 py-3">
            <span class="avatar {{ $item->role === 'owner' ? 'bg-primary' : '' }}">{{ $initials }}</span>
            <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold">
                    {{ $item->name }}
                    @if($item->is(Auth::user()))
                        <span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">Anda</span>
                    @endif
                </div>
                <div class="small text-body-secondary text-truncate">{{ $item->email }}</div>
            </div>
            <span class="badge {{ $item->role === 'owner' ? 'text-bg-primary' : 'bg-info-subtle text-info-emphasis' }}">{{ $item->role === 'owner' ? 'Owner' : 'Staf' }}</span>
            <span class="small text-body-secondary text-nowrap" title="Jumlah transaksi yang dicatat">{{ $item->inbounds_count + $item->outbounds_count }} transaksi</span>
            <div class="text-nowrap">
                <button type="button" class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}" title="Ubah" aria-label="Ubah {{ $item->name }}">
                    <i class="fas fa-pen"></i>
                </button>
                @unless($item->is(Auth::user()))
                <form action="{{ route('users.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm="Hapus akun {{ $item->name }}?" data-confirm-text="Akun yang dihapus tidak dapat login lagi.">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Hapus" aria-label="Hapus {{ $item->name }}"><i class="fas fa-trash"></i></button>
                </form>
                @endunless
            </div>
        </li>
        @endforeach
    </ul>
</div>

<!-- Modal Ubah -->
@foreach($users as $item)
@php($editBag = $errors->getBag('edit'.$item->id))
@php($selectedRole = $editBag->any() ? old('role') : $item->role)
<div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-labelledby="judulEdit{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('users.update', $item->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-header">
                <h2 class="modal-title h5" id="judulEdit{{ $item->id }}">Ubah Pengguna</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <x-form-errors :bag="'edit'.$item->id" class="mb-3" />
                <div class="mb-3">
                    <label class="form-label" for="name{{ $item->id }}">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name{{ $item->id }}" name="name" class="form-control" value="{{ $editBag->any() ? old('name') : $item->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email{{ $item->id }}">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email{{ $item->id }}" name="email" class="form-control" value="{{ $editBag->any() ? old('email') : $item->email }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="role{{ $item->id }}">Peran <span class="text-danger">*</span></label>
                    <select id="role{{ $item->id }}" name="role" class="form-select" required>
                        <option value="staf" @selected($selectedRole === 'staf')>Staf – mencatat barang masuk & keluar</option>
                        <option value="owner" @selected($selectedRole === 'owner')>Owner – akses penuh</option>
                    </select>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="password{{ $item->id }}">Kata Sandi Baru</label>
                        <input type="password" id="password{{ $item->id }}" name="password" class="form-control" autocomplete="new-password" placeholder="Kosongkan jika tetap">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="passwordConfirm{{ $item->id }}">Ulangi Kata Sandi</label>
                        <input type="password" id="passwordConfirm{{ $item->id }}" name="password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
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
@php($tambahBag = $errors->getBag('tambah'))
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="judulTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="judulTambah">Tambah Pengguna</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <x-form-errors bag="tambah" class="mb-3" />
                <div class="mb-3">
                    <label class="form-label" for="nameBaru">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="nameBaru" name="name" class="form-control" value="{{ $tambahBag->any() ? old('name') : '' }}" placeholder="Contoh: Andi" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="emailBaru">Email <span class="text-danger">*</span></label>
                    <input type="email" id="emailBaru" name="email" class="form-control" value="{{ $tambahBag->any() ? old('email') : '' }}" placeholder="Contoh: andi@santaikawankopi.com" required>
                    <div class="form-hint mt-1">Email ini dipakai untuk login.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="roleBaru">Peran <span class="text-danger">*</span></label>
                    <select id="roleBaru" name="role" class="form-select" required>
                        <option value="staf" @selected(! $tambahBag->any() || old('role') === 'staf')>Staf – mencatat barang masuk & keluar</option>
                        <option value="owner" @selected($tambahBag->any() && old('role') === 'owner')>Owner – akses penuh</option>
                    </select>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="passwordBaru">Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password" id="passwordBaru" name="password" class="form-control" autocomplete="new-password" minlength="8" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="passwordConfirmBaru">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password" id="passwordConfirmBaru" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" required>
                    </div>
                </div>
                <div class="form-hint mt-2">Minimal 8 karakter. Sampaikan kata sandi ini langsung kepada staf yang bersangkutan.</div>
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
        @if($tambahBag->any())
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambah')).show();
        @endif
        @foreach($users as $item)
            @if($errors->getBag('edit'.$item->id)->any())
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEdit{{ $item->id }}')).show();
            @endif
        @endforeach
    });
</script>
@endpush
