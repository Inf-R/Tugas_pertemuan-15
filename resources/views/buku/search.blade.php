@extends('layouts.app')

@section('title', 'Cari Buku')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold"><i class="bi bi-search text-primary me-2"></i>Cari Buku</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('buku.index') }}">Buku</a></li>
            <li class="breadcrumb-item active">Pencarian</li>
        </ol>
    </nav>
</div>

{{-- Form Search Advanced --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-semibold">
        <i class="bi bi-funnel me-2"></i>Filter Pencarian
    </div>
    <div class="card-body">
        <form action="{{ route('buku.search') }}" method="GET">
            <div class="row g-3">

                {{-- Keyword --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-search me-1"></i>Kata Kunci
                    </label>
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Cari judul, pengarang, atau penerbit..."
                           value="{{ request('keyword') }}">
                </div>

                {{-- Filter Kategori --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag me-1"></i>Kategori
                    </label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}"
                                {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tahun --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar me-1"></i>Tahun Terbit
                    </label>
                    <select name="tahun" class="form-select">
                        <option value="">-- Semua Tahun --</option>
                        @foreach ($tahunList as $tahun)
                            <option value="{{ $tahun }}"
                                {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Ketersediaan --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-box me-1"></i>Ketersediaan
                    </label>
                    <select name="ketersediaan" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="tersedia" {{ request('ketersediaan') == 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="habis" {{ request('ketersediaan') == 'habis' ? 'selected' : '' }}>
                            Habis
                        </option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    <a href="{{ route('buku.search') }}" class="btn btn-outline-secondary flex-fill">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Hasil Pencarian --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-semibold mb-0">
        Hasil Pencarian
        <span class="badge bg-primary ms-2">{{ $totalBuku }} buku</span>
    </h5>
    <div class="d-flex gap-2">
        <span class="badge bg-success px-3 py-2">
            <i class="bi bi-check-circle me-1"></i>Tersedia: {{ $bukuTersedia }}
        </span>
        <span class="badge bg-danger px-3 py-2">
            <i class="bi bi-x-circle me-1"></i>Habis: {{ $bukuHabis }}
        </span>
    </div>
</div>

@if ($bukus->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-search text-muted" style="font-size:4rem;"></i>
        <h5 class="mt-3 text-muted">Tidak ada buku yang ditemukan</h5>
        <p class="text-muted">Coba ubah kata kunci atau filter pencarian Anda</p>
        <a href="{{ route('buku.search') }}" class="btn btn-primary">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Pencarian
        </a>
    </div>
@else
    {{-- Gunakan BukuCard Component --}}
    <div class="row g-4">
        @foreach ($bukus as $buku)
        <div class="col-md-4">
            <x-buku-card :buku="$buku" :show-actions="true" />
        </div>
        @endforeach
    </div>
@endif

@endsection