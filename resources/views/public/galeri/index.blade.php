@extends('layouts.public')

@section('title', 'Galeri Desa Jimbaran')
@section('meta_description', 'Galeri foto kegiatan dan dokumentasi dari seluruh dusun di Desa Jimbaran – Dusun Jimbaran, Krasak, Manggung, Blater Lor, dan Blater Kidul.')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Galeri</li>
            </ol>
        </nav>
        <h1 class="mb-0"><i class="bi bi-images me-2"></i>Galeri Desa</h1>
    </div>
</div>

<div class="container py-5">

    {{-- Filter Dusun --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('galeri') }}"
           class="btn btn-sm {{ !$dusun ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
            <i class="bi bi-grid me-1"></i>Semua
        </a>
        @foreach(['Dusun Jimbaran', 'Dusun Krasak', 'Dusun Manggung', 'Dusun Blater Lor', 'Dusun Blater Kidul'] as $d)
            <a href="{{ route('galeri', ['dusun' => $d]) }}"
               class="btn btn-sm {{ $dusun === $d ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
                <i class="bi bi-geo-alt me-1"></i>{{ $d }}
            </a>
        @endforeach
    </div>

    @if($dusun)
        <p class="text-muted mb-4 small">
            <i class="bi bi-funnel me-1"></i>Menampilkan galeri dari <strong>{{ $dusun }}</strong>
            — <a href="{{ route('galeri') }}" class="text-decoration-none">Lihat semua</a>
        </p>
    @endif

    @if($galleries->count())
        <div class="row g-4">
            @foreach($galleries as $gallery)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('galeri.show', $gallery->slug) }}" class="text-decoration-none">
                    <div class="card h-100">
                        @if($gallery->cover_image)
                            <img src="{{ Storage::url($gallery->cover_image) }}" alt="{{ $gallery->title }}"
                                 class="card-img-top" style="height:200px;object-fit:cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                                <i class="bi bi-images fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h2 class="card-title fs-6 fw-700 text-dark">{{ $gallery->title }}</h2>
                            <div class="d-flex flex-wrap gap-2 small text-muted mt-1">
                                @if($gallery->dusun)
                                    <span class="badge-category">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $gallery->dusun }}
                                    </span>
                                @endif
                                @if($gallery->event_date)
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ $gallery->event_date->translatedFormat('d F Y') }}</span>
                                @endif
                                <span><i class="bi bi-images me-1"></i>{{ $gallery->images_count }} foto</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-images fs-1 text-muted"></i>
            <p class="text-muted mt-3">
                {{ $dusun ? 'Belum ada galeri untuk ' . $dusun . '.' : 'Belum ada galeri foto.' }}
            </p>
            @if($dusun)
                <a href="{{ route('galeri') }}" class="btn btn-outline-primary mt-2">Lihat Semua Galeri</a>
            @endif
        </div>
    @endif
</div>
@endsection
