{{-- Daftar transaksi gabungan (masuk & keluar). Variabel: $transaksi, $showUser (bool) --}}
<ul class="list-group list-group-flush">
    @foreach($transaksi as $trx)
        <li class="list-group-item d-flex align-items-center gap-3 py-3">
            @if($trx['jenis'] === 'masuk')
                <span class="stat-icon bg-success-subtle text-success rounded d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;" title="Barang masuk"><i class="fas fa-arrow-down"></i></span>
            @else
                <span class="stat-icon bg-primary-subtle text-primary rounded d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;" title="Barang keluar"><i class="fas fa-arrow-up"></i></span>
            @endif
            <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold text-truncate">{{ $trx['nama'] }}</div>
                <div class="small text-body-secondary text-truncate">
                    {{ $trx['waktu']?->translatedFormat('d M, H:i') }}
                    @if(($showUser ?? false) && $trx['oleh']) · {{ $trx['oleh'] }} @endif
                    @if($trx['keterangan']) · {{ $trx['keterangan'] }} @endif
                </div>
            </div>
            <span class="fw-bold text-nowrap {{ $trx['jenis'] === 'masuk' ? 'text-success' : 'text-primary' }}">
                {{ $trx['jenis'] === 'masuk' ? '+' : '−' }}{{ $trx['jumlah'] }} {{ $trx['satuan'] }}
            </span>
        </li>
    @endforeach
</ul>
