@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<x-page-header title="Profil Saya" subtitle="Perbarui nama, email, dan kata sandi akun Anda." />

@php($initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode(''))

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center p-4">
                <span class="avatar mb-3" style="width: 72px; height: 72px; font-size: 1.4rem;">{{ $initials }}</span>
                <div class="fw-bold">{{ $user->name }}</div>
                <div class="small text-body-secondary mb-2">{{ $user->email }}</div>
                <span class="badge {{ $user->role === 'owner' ? 'text-bg-primary' : 'bg-info-subtle text-info-emphasis' }}">{{ $user->role === 'owner' ? 'Owner' : 'Staf' }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <form action="{{ route('profile.update') }}" method="POST" class="card">
            @csrf
            <div class="card-body p-4">
                <x-form-errors class="mb-4" />

                <h2 class="h6 mb-3">Informasi Akun</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <h2 class="h6 mb-1">Ganti Kata Sandi</h2>
                <p class="form-hint mb-3">Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password">
                    </div>
                    <div class="col-md-6">
                        <label for="new_password" class="form-label">Kata Sandi Baru</label>
                        <input type="password" id="new_password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="col-md-6">
                        <label for="new_password_confirmation" class="form-label">Ulangi Kata Sandi Baru</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end p-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
