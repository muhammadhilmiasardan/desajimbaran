@extends('layouts.public')

@section('title', $gallery->title)

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('galeri') }}" class="text-white-50 text-decoration-none">Galeri</a></li>
                <li class="breadcrumb-item active text-white">{{ $gallery->title }}</li>
            </ol>
        </nav>
        <h1 class="mb-1">{{ $gallery->title }}</h1>
        @if($gallery->event_date)
            <div class="small" style="opacity:.85"><i class="bi bi-calendar3 me-1"></i>{{ $gallery->event_date->translatedFormat('d F Y') }}</div>
        @endif
    </div>
</div>

<div class="container py-5">
    @if($gallery->description)
        <p class="text-muted mb-4">{{ $gallery->description }}</p>
    @endif

    @if($gallery->images->count())
        <div class="row g-3" id="lightbox-gallery">
            @foreach($gallery->images as $img)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ Storage::url($img->image_path) }}" data-bs-toggle="modal" data-bs-target="#lightboxModal"
                   data-src="{{ Storage::url($img->image_path) }}" data-caption="{{ $img->caption }}">
                    <div class="card p-0 overflow-hidden" style="cursor:zoom-in">
                        <img src="{{ Storage::url($img->image_path) }}" alt="{{ $img->caption ?? $gallery->title }}"
                             class="img-fluid" style="height:160px;object-fit:cover;transition:transform .3s"
                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-images fs-1 text-muted"></i>
            <p class="text-muted mt-3">Album ini belum memiliki foto.</p>
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('galeri') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Galeri
        </a>
    </div>
</div>

{{-- Lightbox Modal --}}
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="lightboxImg" src="" alt="" class="img-fluid rounded-3" style="max-height:75vh">
                <p id="lightboxCaption" class="text-white-50 small mt-2 mb-0"></p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('[data-bs-target="#lightboxModal"]').forEach(function(el) {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('lightboxImg').src = this.dataset.src;
        document.getElementById('lightboxCaption').textContent = this.dataset.caption || '';
    });
});
</script>
@endpush
@endsection
