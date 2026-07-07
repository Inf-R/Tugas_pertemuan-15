@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
<div class="mb-4">
    <h2>
        <i class="bi bi-search"></i> Hasil Pencarian
        @if($keyword)
            untuk: <mark>{{ $keyword }}</mark>
        @endif
    </h2>
</div>

@if (!$keyword)
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Silakan masukkan kata kunci pencarian di kotak search pada navbar.
    </div>
@else
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#tab-buku">
                <i class="bi bi-book"></i> Buku ({{ $results['buku']->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-anggota">
                <i class="bi bi-people"></i> Anggota ({{ $results['anggota']->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-transaksi">
                <i class="bi bi-receipt"></i> Transaksi ({{ $results['transaksi']->count() }})
            </a>
        </li>
    </ul>

    <div class="tab-content">
        {{-- Tab Buku --}}
        <div class="tab-pane fade show active" id="tab-buku">
            @forelse ($results['buku'] as $buku)
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">
                                {!! str_ireplace($keyword, '<mark>' . $keyword . '</mark>', e($buku->judul)) !!}
                            </h6>
                            <small class="text-muted">
                                <i class="bi bi-person"></i> {{ $buku->pengarang }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-tag"></i> {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                &nbsp;|&nbsp;
                                Stok: {{ $buku->stok }}
                            </small>
                        </div>
                        <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted">Tidak ada buku yang cocok dengan kata kunci "{{ $keyword }}".</p>
            @endforelse
        </div>

        {{-- Tab Anggota --}}
        <div class="tab-pane fade" id="tab-anggota">
            @forelse ($results['anggota'] as $anggota)
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">
                                {!! str_ireplace($keyword, '<mark>' . $keyword . '</mark>', e($anggota->nama)) !!}
                            </h6>
                            <small class="text-muted">
                                <code>{{ $anggota->kode_anggota }}</code>
                                &nbsp;|&nbsp;
                                <i class="bi bi-envelope"></i> {{ $anggota->email }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-telephone"></i> {{ $anggota->telepon }}
                            </small>
                        </div>
                        <a href="{{ route('anggota.show', $anggota->id) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted">Tidak ada anggota yang cocok dengan kata kunci "{{ $keyword }}".</p>
            @endforelse
        </div>

        {{-- Tab Transaksi --}}
        <div class="tab-pane fade" id="tab-transaksi">
            @forelse ($results['transaksi'] as $trx)
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $trx->kode_transaksi }}</h6>
                            <small class="text-muted">
                                <i class="bi bi-person"></i> {{ $trx->anggota->nama }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-book"></i> {{ $trx->buku->judul }}
                                &nbsp;|&nbsp;
                                {!! $trx->status_badge !!}
                            </small>
                        </div>
                        <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted">Tidak ada transaksi yang cocok dengan kata kunci "{{ $keyword }}".</p>
            @endforelse
        </div>
    </div>
@endif
@endsection