@extends('layouts.public')

@section('title', $title)

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white">{{ $title }}</li>
            </ol>
        </nav>
        <h1 class="mb-0">{{ $title }}</h1>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if($page)
                @if($page->featured_image)
                    <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}"
                         class="img-fluid rounded-3 mb-4 w-100" style="max-height:380px;object-fit:cover;">
                @endif
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <div class="post-content lh-lg">{!! $page->content !!}</div>
                </div>
            @else
                <div class="card border-0 shadow-sm p-5 text-center">
                    <i class="bi bi-file-text fs-1 text-muted mb-3"></i>
                    <p class="text-muted">Konten halaman ini sedang dalam penyusunan. Silakan kunjungi kembali.</p>
                </div>
            @endif
        </div>

        {{-- Sidebar navigasi profil --}}
        <div class="col-lg-3 offset-lg-1 mt-4 mt-lg-0">
            <div class="card border-0 shadow-sm p-3" style="position:sticky;top:80px">
                <h3 class="fs-6 fw-700 mb-3 text-primary"><i class="bi bi-list-ul me-1"></i>Profil Desa</h3>
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-1"><a href="{{ route('profil.sejarah') }}" class="text-decoration-none text-dark py-1 d-block rounded px-2 {{ request()->routeIs('profil.sejarah') ? 'bg-success-subtle text-success fw-600' : '' }}">Sejarah Desa</a></li>
                    <li class="mb-1"><a href="{{ route('profil.visi-misi') }}" class="text-decoration-none text-dark py-1 d-block rounded px-2 {{ request()->routeIs('profil.visi-misi') ? 'bg-success-subtle text-success fw-600' : '' }}">Visi dan Misi</a></li>
                    <li class="mb-1"><a href="{{ route('profil.geografis') }}" class="text-decoration-none text-dark py-1 d-block rounded px-2 {{ request()->routeIs('profil.geografis') ? 'bg-success-subtle text-success fw-600' : '' }}">Kondisi Geografis</a></li>
                    <li class="mb-1"><a href="{{ route('profil.demografi') }}" class="text-decoration-none text-dark py-1 d-block rounded px-2 {{ request()->routeIs('profil.demografi') ? 'bg-success-subtle text-success fw-600' : '' }}">Demografi</a></li>
                    <li class="mb-1"><a href="{{ route('profil.struktur') }}" class="text-decoration-none text-dark py-1 d-block rounded px-2 {{ request()->routeIs('profil.struktur') ? 'bg-success-subtle text-success fw-600' : '' }}">Struktur Organisasi</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.post-content img { max-width: 100%; height: auto; border-radius: 8px; margin: 1rem 0; }
.post-content p { margin-bottom: 1rem; }
.post-content h2 { font-size: 1.35rem; margin-top: 1.5rem; }
</style>
@endpush
@endsection
