@extends('layouts.public')

@section('title', 'Pengumuman')
@section('meta_description', 'Pengumuman resmi dari Desa Jimbaran.')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Pengumuman</li>
            </ol>
        </nav>
        <h1 class="mb-0"><i class="bi bi-megaphone me-2"></i>Pengumuman</h1>
    </div>
</div>

<div class="container py-5">
    @if($announcements->count())
        <div class="d-flex flex-column gap-3">
            @foreach($announcements as $ann)
            <a href="{{ route('informasi.pengumuman.show', $ann->slug) }}" class="text-decoration-none">
                <div class="doc-item">
                    <div class="doc-icon"><i class="bi bi-megaphone-fill"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-600 text-dark">{{ $ann->title }}</div>
                        <div class="d-flex flex-wrap gap-3 mt-1 small text-muted">
                            <span><i class="bi bi-calendar3 me-1"></i>{{ $ann->created_at->translatedFormat('d F Y') }}</span>
                            @if($ann->end_date)
                                <span><i class="bi bi-clock me-1"></i>Berlaku hingga {{ $ann->end_date->translatedFormat('d F Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted flex-shrink-0"></i>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $announcements->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-megaphone fs-1 text-muted"></i>
            <p class="text-muted mt-3">Tidak ada pengumuman aktif saat ini.</p>
        </div>
    @endif
</div>
@endsection
