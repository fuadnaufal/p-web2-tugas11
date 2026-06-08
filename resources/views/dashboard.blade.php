<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <h1 class="mb-4">📚 Dashboard Perpustakaan</h1>
    
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white"><strong>⚡ Quick Links Menu Utama</strong></div>
        <div class="card-body">
            <a href="{{ route('buku.index') }}" class="btn btn-primary me-2">📖 Kelola Buku</a>
            <a href="#" class="btn btn-success me-2">👥 Kelola Anggota</a>
            <a href="#" class="btn btn-warning">🔄 Transaksi Pinjam</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white"><strong>📈 Statistik Buku</strong></div>
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-4">
                            <h3>{{ $totalBuku }}</h3>
                            <small class="text-muted">Total Buku</small>
                        </div>
                        <div class="col-4 text-success">
                            <h3>{{ $bukuTersedia }}</h3>
                            <small>Tersedia</small>
                        </div>
                        <div class="col-4 text-danger">
                            <h3>{{ $bukuHabis }}</h3>
                            <small>Habis</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white"><strong>📈 Statistik Anggota</strong></div>
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-4">
                            <h3>{{ $totalAnggota }}</h3>
                            <small class="text-muted">Total Anggota</small>
                        </div>
                        <div class="col-4 text-success">
                            <h3>{{ $anggotaAktif }}</h3>
                            <small>Aktif</small>
                        </div>
                        <div class="col-4 text-danger">
                            <h3>{{ $anggotaNonaktif }}</h3>
                            <small>Nonaktif</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white"><strong>🆕 5 Buku Terbaru</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse($bukuTerbaru as $buku)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $buku->judul }}</strong> <br>
                                <small class="text-muted">Kategori: {{ $buku->kategori }} | Stok: {{ $buku->stok }}</small>
                            </div>
                            <span class="badge bg-secondary rounded-pill">{{ $buku->created_at->format('d M Y') }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-3">Belum ada data buku.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark"><strong>🆕 5 Anggota Terbaru</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse($anggotaTerbaru as $anggota)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $anggota->nama }}</strong> <br>
                                <small class="text-muted">Email: {{ $anggota->email ?? '-' }}</small>
                            </div>
                            <span class="badge bg-{{ $anggota->status == 'aktif' ? 'success' : 'danger' }} rounded-pill">
                                {{ ucfirst($anggota->status) }}
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-3">Belum ada data anggota.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>