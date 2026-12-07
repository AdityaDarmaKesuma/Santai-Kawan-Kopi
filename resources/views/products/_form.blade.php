{{-- Form bahan baku bersama untuk tambah & ubah. Variabel: $product (opsional), $categories --}}
@php($product = $product ?? null)
@php($daftarSatuan = ['Gram', 'Kg', 'ML', 'Liter', 'Pcs', 'Pack', 'Botol', 'Karton'])

<x-form-errors class="mb-4" />

<div class="row g-3">
    <div class="col-md-4">
        <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
        <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $product?->kode_barang) }}"
               class="form-control @error('kode_barang') is-invalid @enderror" placeholder="Contoh: KB-001" required>
    </div>
    <div class="col-md-8">
        <label for="nama_barang" class="form-label">Nama Bahan Baku <span class="text-danger">*</span></label>
        <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $product?->nama_barang) }}"
               class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Contoh: Biji Kopi Arabika Gayo" required>
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
            <option value="">-- Pilih kategori --</option>
            @foreach($categories as $kategori)
                <option value="{{ $kategori->nama_kategori }}" @selected(old('kategori', $product?->kategori) === $kategori->nama_kategori)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>
        @if($categories->isEmpty())
            <div class="form-hint mt-1">Belum ada kategori. <a href="{{ route('categories.index') }}">Tambah kategori dulu</a>.</div>
        @endif
    </div>
    <div class="col-md-6">
        <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
        <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $product?->satuan) }}" list="daftarSatuan"
               class="form-control @error('satuan') is-invalid @enderror" placeholder="Contoh: Gram, Liter, Pcs" required>
        <datalist id="daftarSatuan">
            @foreach($daftarSatuan as $satuan)
                <option value="{{ $satuan }}">
            @endforeach
        </datalist>
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">{{ $product ? 'Stok Saat Ini' : 'Stok Awal' }} <span class="text-danger">*</span></label>
        <input type="number" id="stok" name="stok" value="{{ old('stok', $product?->stok ?? 0) }}" min="0" step="1"
               class="form-control @error('stok') is-invalid @enderror" required>
        <div class="form-hint mt-1">
            @if($product)
                Untuk penambahan atau pemakaian rutin, gunakan menu Barang Masuk/Keluar agar tercatat di riwayat.
            @else
                Jumlah stok fisik saat bahan baku pertama kali didaftarkan.
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <label for="stok_minimal" class="form-label">Batas Stok Minimal <span class="text-danger">*</span></label>
        <input type="number" id="stok_minimal" name="stok_minimal" value="{{ old('stok_minimal', $product?->stok_minimal) }}" min="0" step="1"
               class="form-control @error('stok_minimal') is-invalid @enderror" placeholder="Contoh: 10" required>
        <div class="form-hint mt-1">Ditandai "Menipis" jika stok sama dengan atau di bawah angka ini.</div>
    </div>
</div>
