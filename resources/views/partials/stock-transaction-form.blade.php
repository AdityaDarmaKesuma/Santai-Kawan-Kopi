{{--
    Form transaksi stok bersama untuk Barang Masuk & Barang Keluar.
    Variabel: $mode ('masuk'|'keluar'), $products, $action (URL), $cancelUrl
--}}
@php($isMasuk = $mode === 'masuk')

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="card">
            <div class="card-body p-4">
                <x-form-errors class="mb-4" />

                @if($products->isEmpty())
                    <x-empty-state icon="fa-box-open" message="Belum ada data bahan baku. Minta Owner menambahkan bahan baku terlebih dahulu." />
                @else
                <form action="{{ $action }}" method="POST" data-stock-form="{{ $mode }}">
                    @csrf

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Bahan Baku <span class="text-danger">*</span></label>
                        <select id="product_id" name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">-- Pilih bahan baku --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-stok="{{ $product->stok }}"
                                        data-minimal="{{ $product->stok_minimal }}"
                                        data-satuan="{{ $product->satuan }}"
                                        @selected(old('product_id') == $product->id)>
                                    {{ $product->kode_barang }} – {{ $product->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-hint mt-1">Ketik nama atau kode untuk mencari.</div>
                    </div>

                    @if($isMasuk)
                    <div class="mb-3">
                        <label for="supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" id="supplier" name="supplier" value="{{ old('supplier') }}"
                               class="form-control @error('supplier') is-invalid @enderror"
                               placeholder="Contoh: CV Kopi Nusantara" required maxlength="255">
                    </div>
                    @endif

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah {{ $isMasuk ? 'Masuk' : 'Keluar' }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}"
                                   class="form-control @error('jumlah') is-invalid @enderror"
                                   min="1" step="1" inputmode="numeric" placeholder="0" required>
                            <span class="input-group-text" data-unit-label>satuan</span>
                        </div>
                    </div>

                    <div class="stock-preview mb-3" data-stock-preview aria-live="polite"></div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label">Keterangan <span class="text-body-secondary fw-normal">(opsional)</span></label>
                        <textarea id="keterangan" name="keterangan" rows="2" class="form-control"
                                  placeholder="{{ $isMasuk ? 'Contoh: Kondisi barang baik, nota no. 123' : 'Contoh: Pemakaian shift pagi' }}">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                        <a href="{{ $cancelUrl }}" class="btn btn-light border order-3 order-sm-1">Batal</a>
                        <button type="submit" name="catat_lagi" value="1" class="btn btn-outline-{{ $isMasuk ? 'success' : 'primary' }} order-2">
                            Simpan &amp; Catat Lagi
                        </button>
                        <button type="submit" class="btn btn-{{ $isMasuk ? 'success' : 'primary' }} order-1 order-sm-3">
                            <i class="fas fa-check me-1"></i> Simpan
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
