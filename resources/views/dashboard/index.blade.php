@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <h1 class="fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard</h1>
    <p class="text-muted mb-0">Ringkasan statistik sistem perpustakaan</p>
</div>

{{-- =============================================
     Statistik Buku
     ============================================= --}}
<h5 class="fw-semibold mb-3"><i class="bi bi-book me-2 text-primary"></i>Statistik Buku</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Total Buku</p>
                    <h2 class="fw-bold mb-0">{{ $totalBuku }}</h2>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-book-fill text-primary fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Buku Tersedia</p>
                    <h2 class="fw-bold mb-0 text-success">{{ $bukuTersedia }}</h2>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-check-circle-fill text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Buku Habis</p>
                    <h2 class="fw-bold mb-0 text-danger">{{ $bukuHabis }}</h2>
                </div>
                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-x-circle-fill text-danger fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =============================================
     Statistik Anggota
     ============================================= --}}
<h5 class="fw-semibold mb-3"><i class="bi bi-people me-2 text-success"></i>Statistik Anggota</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Total Anggota</p>
                    <h2 class="fw-bold mb-0">{{ $totalAnggota }}</h2>
                </div>
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-people-fill text-info fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Anggota Aktif</p>
                    <h2 class="fw-bold mb-0 text-success">{{ $anggotaAktif }}</h2>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-person-check-fill text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Anggota Nonaktif</p>
                    <h2 class="fw-bold mb-0 text-secondary">{{ $anggotaNonaktif }}</h2>
                </div>
                <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-person-x-fill text-secondary fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =============================================
     Statistik Transaksi
     ============================================= --}}
<h5 class="fw-semibold mb-3"><i class="bi bi-arrow-left-right me-2 text-warning"></i>Statistik Transaksi</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Total Transaksi</p>
                    <h2 class="fw-bold mb-0">{{ $totalTransaksi }}</h2>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-receipt text-primary fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Sedang Dipinjam</p>
                    <h2 class="fw-bold mb-0 text-warning">{{ $sedangDipinjam }}</h2>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-hourglass-split text-warning fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Transaksi Hari Ini</p>
                    <h2 class="fw-bold mb-0 text-info">{{ $transaksiHariIni }}</h2>
                </div>
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-calendar-check text-info fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-danger h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Buku Terlambat</p>
                    <h2 class="fw-bold mb-0 text-danger">{{ $transaksiTerlambat->count() }}</h2>
                </div>
                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =============================================
     Aksi Cepat
     ============================================= --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-semibold mb-3"><i class="bi bi-lightning-charge me-2 text-warning"></i>Aksi Cepat</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <a href="{{ route('buku.create') }}" class="btn btn-outline-primary w-100 py-3 text-start">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Buku
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('anggota.create') }}" class="btn btn-outline-success w-100 py-3 text-start">
                    <i class="bi bi-person-plus me-2"></i>Tambah Anggota
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('transaksi.create') }}" class="btn btn-outline-warning w-100 py-3 text-start">
                    <i class="bi bi-arrow-left-right me-2"></i>Pinjam Buku
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('transaksi.laporan') }}" class="btn btn-outline-info w-100 py-3 text-start">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

{{-- =============================================
     Buku Terlambat Widget (Tugas 3)
     ============================================= --}}
@if($transaksiTerlambat->count() > 0)
<div class="card border-danger border-0 shadow-sm mb-4">
    <div class="card-header bg-danger text-white fw-semibold">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>Buku Terlambat Dikembalikan ({{ $transaksiTerlambat->count() }})
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Kembali</th>
                        <th>Terlambat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksiTerlambat as $tl)
                    <tr class="table-danger">
                        <td><code>{{ $tl->kode_transaksi }}</code></td>
                        <td>{{ $tl->anggota->nama }}</td>
                        <td>{{ Str::limit($tl->buku->judul, 30) }}</td>
                        <td>{{ $tl->tanggal_kembali->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-danger">
                                <i class="bi bi-clock me-1"></i>{{ $tl->terlambat }} hari
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('transaksi.show', $tl->id) }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row g-4">

    {{-- 5 Transaksi Terbaru --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-warning text-dark fw-semibold">
                <i class="bi bi-clock-history me-2"></i>5 Transaksi Terbaru
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $trx)
                            <tr>
                                <td><code>{{ $trx->kode_transaksi }}</code></td>
                                <td>{{ $trx->anggota->nama }}</td>
                                <td>{{ Str::limit($trx->buku->judul, 25) }}</td>
                                <td>{{ $trx->tanggal_pinjam->format('d M Y') }}</td>
                                <td>
                                    @if($trx->status == 'Dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                        @if($trx->terlambat > 0)
                                            <span class="badge bg-danger">Terlambat {{ $trx->terlambat }} hari</span>
                                        @endif
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3"></i><br>Belum ada transaksi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-warning w-100">
                    Lihat Semua Transaksi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-dark text-white fw-semibold">
                <i class="bi bi-lightning-charge me-2"></i>Quick Links
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('buku.index') }}" class="btn btn-outline-primary text-start">
                    <i class="bi bi-book me-2"></i>Kelola Buku
                </a>
                <a href="{{ route('buku.create') }}" class="btn btn-outline-success text-start">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru
                </a>
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-info text-start">
                    <i class="bi bi-people me-2"></i>Kelola Anggota
                </a>
                <a href="{{ route('anggota.create') }}" class="btn btn-outline-warning text-start">
                    <i class="bi bi-person-plus me-2"></i>Tambah Anggota Baru
                </a>
                <a href="{{ route('transaksi.create') }}" class="btn btn-outline-danger text-start">
                    <i class="bi bi-arrow-left-right me-2"></i>Pinjam Buku
                </a>
                <a href="{{ route('buku.search') }}" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-search me-2"></i>Cari Buku
                </a>
            </div>
        </div>
    </div>

</div>
@endsection