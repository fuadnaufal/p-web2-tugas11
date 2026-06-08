<div class="card h-100 shadow-sm border-0">
    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
        <i class="fas fa-book text-secondary" style="font-size: 4rem;"></i>
    </div>

    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <span class="badge bg-info text-dark text-uppercase px-2 py-1" style="font-size: 0.75rem;">
                {{ $buku->kategori }}
            </span>
        </div>

        <h5 class="card-title mb-1 text-truncate" title="{{ $buku->judul }}">
            {{ $buku->judul }}
        </h5>
        <p class="card-text text-muted small mb-3">
            Oleh: <strong>{{ $buku->pengarang }}</strong>
        </p>

        <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-primary fw-bold" style="font-size: 1.1rem;">
                    Rp {{ number_format($buku->harga, 0, ',', '.') }}
                </span>
                <span class="small text-muted">
                    Stok: {{ $buku->stok }}
                </span>
            </div>

            <div class="mb-3">
                @if($buku->stok > 0)
                    <span class="badge bg-success-subtle text-success border border-success d-block text-center py-1.5">
                        🟢 Tersedia
                    </span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger d-block text-center py-1.5">
                        🔴 Habis
                    </span>
                @endif
            </div>
        </div>

        @if($showActions)
            <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-2">
                <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                    <i class="fas fa-eye me-1"></i> Detail
                </a>
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm text-white flex-grow-1">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
            </div>
        @endif
    </div>
</div>