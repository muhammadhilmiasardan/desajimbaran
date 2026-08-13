@extends('layouts.public')

@section('title', $post->title)
@section('meta_description', $post->excerpt ?? Str::limit(strip_tags($post->content), 160))

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('informasi.berita') }}" class="text-white-50 text-decoration-none">Berita</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($post->title, 40) }}</li>
            </ol>
        </nav>
        @if($post->category)
            <span class="badge bg-white text-primary fw-600 mb-2">{{ $post->category->name }}</span>
        @endif
        <h1 class="mb-2">{{ $post->title }}</h1>
        <div class="d-flex flex-wrap gap-3 small" style="opacity:.85">
            <span><i class="bi bi-calendar3 me-1"></i>{{ $post->published_at?->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y') }}</span>
            @if($post->author)
                <span><i class="bi bi-person me-1"></i>{{ $post->author->name }}</span>
            @endif
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            @if($post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}"
                     class="img-fluid rounded-3 mb-4 w-100" style="max-height:420px;object-fit:cover;">
            @endif

            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:var(--radius)">
                <div class="post-content lh-lg">
                    {!! $post->content !!}
                </div>
            </div>

            {{-- Share --}}
            <div class="d-flex align-items-center gap-2 mt-4">
                <span class="small text-muted">Bagikan:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="bi bi-whatsapp"></i>
                </a>
            </div>
        </div>

        {{-- Sidebar: Berita Terkait --}}
        <div class="col-lg-4 mt-4 mt-lg-0">
            @if($related->count())
            <div class="card border-0 shadow-sm p-3" style="border-radius:var(--radius)">
                <h3 class="fs-6 fw-700 mb-3"><i class="bi bi-newspaper me-2 text-primary"></i>Berita Terkait</h3>
                @foreach($related as $rel)
                <a href="{{ route('informasi.berita.show', $rel->slug) }}" class="text-decoration-none">
                    <div class="d-flex gap-3 mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        @if($rel->featured_image)
                            <img src="{{ Storage::url($rel->featured_image) }}" alt="{{ $rel->title }}"
                                 class="rounded-2 flex-shrink-0" style="width:70px;height:55px;object-fit:cover;">
                        @endif
                        <div>
                            <div class="fw-600 text-dark small lh-sm">{{ Str::limit($rel->title, 70) }}</div>
                            <div class="text-muted" style="font-size:.72rem">
                                {{ $rel->published_at?->translatedFormat('d M Y') ?? $rel->created_at->translatedFormat('d M Y') }}
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('informasi.berita') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Berita
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.post-content img { max-width: 100%; height: auto; border-radius: 8px; margin: 1rem 0; }
.post-content h2, .post-content h3 { margin-top: 1.5rem; }
.post-content p { margin-bottom: 1rem; }
</style>
@endpush
@endsection
