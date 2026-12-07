{{-- Daftar bahan baku yang stoknya habis atau di bawah batas minimal --}}
<div class="card h-100">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-triangle-exclamation text-warning me-2"></i>Perlu Restok</span>
        <span class="badge text-bg-{{ $daftarStokMenipis->isEmpty() ? 'success' : 'danger' }}">{{ $daftarStokMenipis->count() }} bahan baku</span>
    </div>
    @if($daftarStokMenipis->isEmpty())
        <div class="card-body">
            <x-empty-state icon="fa-circle-check" message="Semua bahan baku masih di atas batas stok minimal." />
        </div>
    @else
        <ul class="list-group list-group-flush">
            @foreach($daftarStokMenipis as $item)
                @php($status = $item->stockStatus())
                <li class="list-group-item d-flex justify-content-between align-items-center gap-3 py-3 {{ $status['key'] === 'habis' ? 'list-group-item-danger' : '' }}">
                    <div class="min-w-0">
                        <div class="fw-semibold text-truncate">{{ $item->nama_barang }}</div>
                        <div class="small text-body-secondary">{{ $item->kode_barang }} · Minimal {{ $item->stok_minimal }} {{ $item->satuan }}</div>
                    </div>
                    <x-stock-badge :stok="$item->stok" :minimal="$item->stok_minimal" :satuan="$item->satuan" class="flex-shrink-0" />
                </li>
            @endforeach
        </ul>
    @endif
</div>
