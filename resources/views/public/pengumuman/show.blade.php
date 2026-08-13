@extends('layouts.public')

@section('title', $announcement->title)
@section('meta_description', Str::limit(strip_tags($announcement->content), 160))

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('informasi.pengumuman') }}" class="text-white-50 text-decoration-none">Pengumuman</a></li>
                <li class="breadcrumb-item active text-white">{{ Str::limit($announcement->title, 40) }}</li>
            </ol>
        </nav>
        <h1 class="mb-2">{{ $announcement->title }}</h1>
        <div class="small" style="opacity:.85">
            <i class="bi bi-calendar3 me-1"></i>{{ $announcement->created_at->translatedFormat('d F Y') }}
            @if($announcement->end_date)
                &nbsp;·&nbsp;<i class="bi bi-clock me-1"></i>Berlaku hingga {{ $announcement->end_date->translatedFormat('d F Y') }}
            @endif
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <div class="post-content lh-lg">{!! $announcement->content !!}</div>

                @if($announcement->attachment)
                <div class="mt-4 pt-4 border-top">
                    <h3 class="fs-6 fw-700 mb-3"><i class="bi bi-paperclip me-1 text-primary"></i>Lampiran</h3>
                    <a href="{{ Storage::url($announcement->attachment) }}" target="_blank"
                       class="btn btn-outline-primary">
                        <i class="bi bi-download me-1"></i>Unduh Lampiran
                    </a>
                </div>
                @endif
            </div>
            <div class="mt-3">
                <a href="{{ route('informasi.pengumuman') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.post-content img { max-width: 100%; height: auto; border-radius: 8px; margin: 1rem 0; }
.post-content p { margin-bottom: 1rem; }
</style>
@endpush
@endsection
