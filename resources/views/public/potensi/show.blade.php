@extends('layouts.public')

@section('title', $potential->name)
@section('meta_description', Str::limit(strip_tags($potential->description), 160))

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('potensi.index') }}" class="text-white-50 text-decoration-none">Potensi Desa</a></li>
                <li class="breadcrumb-item active text-white">{{ Str::limit($potential->name, 40) }}</li>
            </ol>
        </nav>
        <h1 class="mb-1">{{ $potential->name }}</h1>
        <span class="badge bg-white text-primary fw-600">{{ match($potential->category) {
            'umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', default => 'Produk Unggulan'
        } }}</span>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            @if($potential->image)
                <img src="{{ Storage::url($potential->image) }}" alt="{{ $potential->name }}"
                     class="img-fluid rounded-3 mb-4 w-100" style="max-height:400px;object-fit:cover;">
            @endif
            <div class="card border-0 shadow-sm p-4">
                <div class="post-content lh-lg">{!! $potential->description !!}</div>
                @if($potential->address || $potential->contact)
                <div class="mt-4 pt-3 border-top">
                    <h3 class="fs-6 fw-700 mb-2">Informasi Kontak</h3>
                    @if($potential->address)
                        <p class="small text-muted mb-1"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>{{ $potential->address }}</p>
                    @endif
                    @if($potential->contact)
                        <p class="small text-muted mb-0"><i class="bi bi-telephone-fill me-2 text-primary"></i>{{ $potential->contact }}</p>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4 mt-4 mt-lg-0">
            @if($related->count())
            <div class="card border-0 shadow-sm p-3">
                <h3 class="fs-6 fw-700 mb-3"><i class="bi bi-grid me-1 text-primary"></i>Potensi Lainnya</h3>
                @foreach($related as $rel)
                <a href="{{ route('potensi.show', $rel->slug) }}" class="text-decoration-none d-flex gap-3 mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                    @if($rel->image)
                        <img src="{{ Storage::url($rel->image) }}" alt="{{ $rel->name }}"
                             class="rounded-2 flex-shrink-0" style="width:65px;height:55px;object-fit:cover;">
                    @endif
                    <div>
                        <div class="fw-600 text-dark small">{{ $rel->name }}</div>
                        <div class="text-muted" style="font-size:.72rem">{{ match($rel->category) {
                            'umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', default => 'Produk Unggulan'
                        } }}</div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif
            <div class="mt-3">
                <a href="{{ route('potensi.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>.post-content img { max-width:100%; border-radius:8px; margin:1rem 0; }</style>
@endpush
@endsection
