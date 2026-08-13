@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'Website resmi Desa Jimbaran, Kecamatan Bandungan, Kabupaten Semarang, Jawa Tengah. Informasi berita, pengumuman, agenda, dan potensi desa.')

@section('content')

{{-- HERO --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-7 hero-content">
                <div class="hero-badge">
                    <i class="bi bi-geo-alt-fill"></i>
                    Kec. Bandungan, Kab. Semarang, Jawa Tengah
                </div>
                <h1 class="display-5 fw-700 mb-3">
                    Selamat Datang di<br>
                    <span style="color: #86efac;">Desa Jimbaran</span>
                </h1>
                <p class="fs-5 mb-4" style="opacity:.9;">
                    Pusat informasi resmi Desa Jimbaran. Temukan berita, pengumuman, agenda kegiatan, dan berbagai potensi desa kami.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('informasi.berita') }}" class="btn btn-light fw-600 px-4">
                        <i class="bi bi-newspaper me-2"></i>Baca Berita
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-outline-light fw-600 px-4">
                        <i class="bi bi-envelope me-2"></i>Kirim Aspirasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
@php
    $stats = [
        ['label' => 'Jumlah Penduduk', 'value' => \App\Models\Setting::get('jumlah_penduduk', '—'), 'icon' => 'bi-people-fill'],
        ['label' => 'Jumlah KK',       'value' => \App\Models\Setting::get('jumlah_kk', '—'),       'icon' => 'bi-house-fill'],
        ['label' => 'Jumlah Dusun',    'value' => \App\Models\Setting::get('jumlah_dusun', '5'),    'icon' => 'bi-map-fill'],
        ['label' => 'Luas Wilayah',    'value' => \App\Models\Setting::get('luas_wilayah', '—').' Ha', 'icon' => 'bi-globe-asia-australia'],
    ];
@endphp
<section class="stats-section">
    <div class="container">
        <div class="row g-3">
            @foreach($stats as $stat)
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <i class="bi {{ $stat['icon'] }} fs-3 mb-2 d-block" style="opacity:.8"></i>
                    <div class="stat-number">{{ $stat['value'] }}</div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SAMBUTAN KEPALA DESA --}}
@php $sambutan = \App\Models\Setting::get('sambutan_kepala_desa'); @endphp
@if($sambutan)
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-success-subtle d-inline-flex align-items-center justify-content-center overflow-hidden" style="width:130px;height:130px;">
                    <img src="{{ asset('images/kepala-desa.jpg') }}" alt="Foto Kepala Desa" class="w-100 h-100" style="object-fit:cover;">
                </div>
                <div class="fw-700 mt-3">{{ \App\Models\Setting::get('nama_kepala_desa', 'Kepala Desa') }}</div>
                <div class="text-muted small">Kepala Desa Jimbaran</div>
            </div>
            <div class="col-md-9">
                <div class="section-label">Sambutan</div>
                <h2 class="section-title text-start">Sambutan Kepala Desa</h2>
                <p class="text-muted">{{ $sambutan }}</p>
            </div>
        </div>
    </div>
</section>
@endif

{{-- BERITA TERBARU --}}
@if($posts->count())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="section-label">Terkini</div>
                <h2 class="section-title text-start mb-0">Berita Terbaru</h2>
            </div>
            <a href="{{ route('informasi.berita') }}" class="btn btn-outline-primary d-none d-md-inline-flex">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card news-card h-100">
                    @if($post->featured_image)
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="card-img-top" style="height:200px;object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        @if($post->category)
                            <span class="badge-category mb-2 d-inline-block">{{ $post->category->name }}</span>
                        @endif
                        <h3 class="card-title fs-6">
                            <a href="{{ route('informasi.berita.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        @if($post->excerpt)
                            <p class="card-text text-muted small">{{ Str::limit($post->excerpt, 100) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $post->published_at?->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y') }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4 d-md-none">
            <a href="{{ route('informasi.berita') }}" class="btn btn-outline-primary">Lihat Semua Berita</a>
        </div>
    </div>
</section>
@endif

{{-- PENGUMUMAN AKTIF --}}
@if($announcements->count())
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="section-label">Resmi</div>
                <h2 class="section-title text-start mb-0">Pengumuman Aktif</h2>
            </div>
            <a href="{{ route('informasi.pengumuman') }}" class="btn btn-outline-primary d-none d-md-inline-flex">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3">
            @foreach($announcements as $ann)
            <div class="col-md-6">
                <a href="{{ route('informasi.pengumuman.show', $ann->slug) }}" class="text-decoration-none">
                    <div class="doc-item">
                        <div class="doc-icon"><i class="bi bi-megaphone-fill"></i></div>
                        <div>
                            <div class="fw-600 text-dark">{{ $ann->title }}</div>
                            @if($ann->end_date)
                                <small class="text-muted">Berlaku hingga {{ $ann->end_date->translatedFormat('d F Y') }}</small>
                            @endif
                        </div>
                        <i class="bi bi-chevron-right text-muted ms-auto"></i>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- AGENDA TERDEKAT --}}
@if($agendas->count())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="section-label">Kegiatan</div>
                <h2 class="section-title text-start mb-0">Agenda Mendatang</h2>
            </div>
            <a href="{{ route('informasi.agenda') }}" class="btn btn-outline-primary d-none d-md-inline-flex">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3">
            @foreach($agendas as $agenda)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-3">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="text-center flex-shrink-0" style="min-width:52px;">
                            <div class="fw-700 fs-4 lh-1 text-primary">{{ $agenda->start_at->format('d') }}</div>
                            <div class="small text-muted text-uppercase">{{ $agenda->start_at->translatedFormat('M') }}</div>
                        </div>
                        <div>
                            <div class="fw-600 mb-1">{{ $agenda->title }}</div>
                            @if($agenda->location)
                                <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $agenda->location }}</div>
                            @endif
                            <div class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $agenda->start_at->format('H:i') }} WIB</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- POTENSI DESA UNGGULAN --}}
@if($potentials->count())
<section class="py-5 bg-white">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Keunggulan</div>
            <h2 class="section-title">Potensi Desa Unggulan</h2>
            <p class="section-desc">Berbagai potensi dan kekayaan yang dimiliki Desa Jimbaran</p>
        </div>
        <div class="row g-4">
            @foreach($potentials as $pot)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('potensi.show', $pot->slug) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        @if($pot->image)
                            <img src="{{ Storage::url($pot->image) }}" alt="{{ $pot->name }}" class="rounded-circle mx-auto mb-3" style="width:80px;height:80px;object-fit:cover;">
                        @else
                            <div class="bg-success-subtle rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width:80px;height:80px;">
                                <i class="bi bi-star-fill fs-2 text-success"></i>
                            </div>
                        @endif
                        <h3 class="fs-6 fw-700 text-dark">{{ $pot->name }}</h3>
                        <span class="badge-category">{{ match($pot->category) {
                            'umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', default => 'Produk Unggulan'
                        } }}</span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('potensi.index') }}" class="btn btn-primary">Lihat Semua Potensi</a>
        </div>
    </div>
</section>
@endif

@endsection
