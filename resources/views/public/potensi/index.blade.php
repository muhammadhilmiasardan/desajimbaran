@extends('layouts.public')

@section('title', 'Potensi Desa Jimbaran')
@section('meta_description', 'Berbagai potensi unggulan Desa Jimbaran – UMKM, pertanian, wisata, dan produk unggulan.')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Potensi Desa</li>
            </ol>
        </nav>
        <h1 class="mb-0"><i class="bi bi-star me-2"></i>Potensi Desa</h1>
    </div>
</div>

<div class="container py-5">
    {{-- Filter Kategori --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('potensi.index') }}" class="btn btn-sm {{ !request('kategori') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">Semua</a>
        @foreach(['umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', 'produk_unggulan' => 'Produk Unggulan'] as $val => $label)
            <a href="{{ route('potensi.index', ['kategori' => $val]) }}"
               class="btn btn-sm {{ request('kategori') === $val ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">{{ $label }}</a>
        @endforeach
    </div>

    @if($potentials->count())
        <div class="row g-4">
            @foreach($potentials as $pot)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('potensi.show', $pot->slug) }}" class="text-decoration-none">
                    <div class="card h-100">
                        @if($pot->image)
                            <img src="{{ Storage::url($pot->image) }}" alt="{{ $pot->name }}"
                                 class="card-img-top" style="height:200px;object-fit:cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-success-subtle" style="height:200px;">
                                <i class="bi bi-star-fill fs-1 text-success"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <span class="badge-category mb-2 d-inline-block">{{ match($pot->category) {
                                'umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', default => 'Produk Unggulan'
                            } }}</span>
                            @if($pot->is_featured)
                                <span class="badge ms-1" style="background:var(--accent);color:#fff;font-size:.7rem"><i class="bi bi-star-fill me-1"></i>Unggulan</span>
                            @endif
                            <h2 class="card-title fs-6 fw-700 text-dark mt-1">{{ $pot->name }}</h2>
                            @if($pot->address)
                                <p class="small text-muted mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $pot->address }}</p>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $potentials->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-star fs-1 text-muted"></i>
            <p class="text-muted mt-3">Belum ada data potensi desa.</p>
        </div>
    @endif
</div>
@endsection
