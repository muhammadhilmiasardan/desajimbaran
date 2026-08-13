@extends('layouts.public')

@section('title', 'Berita')
@section('meta_description', 'Kumpulan berita dan informasi terbaru dari Desa Jimbaran.')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Berita</li>
            </ol>
        </nav>
        <h1 class="mb-0"><i class="bi bi-newspaper me-2"></i>Berita Desa</h1>
    </div>
</div>

<div class="container py-5">
    {{-- Search --}}
    <form method="GET" class="mb-4">
        <div class="input-group" style="max-width:500px">
            <input type="text" name="q" class="form-control" placeholder="Cari berita..." value="{{ request('q') }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>

    @if($posts->count())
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
                        <h2 class="card-title fs-6">
                            <a href="{{ route('informasi.berita.show', $post->slug) }}">{{ $post->title }}</a>
                        </h2>
                        @if($post->excerpt)
                            <p class="card-text text-muted small">{{ Str::limit($post->excerpt, 100) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-top pt-2 pb-3 px-3">
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $post->published_at?->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y') }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-newspaper fs-1 text-muted"></i>
            <p class="text-muted mt-3">Belum ada berita yang diterbitkan.</p>
        </div>
    @endif
</div>
@endsection
