@extends('layouts.public')

@section('title', 'Struktur Organisasi Perangkat Desa')
@section('meta_description', 'Daftar perangkat Desa Jimbaran beserta jabatan masing-masing.')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Perangkat Desa</li>
            </ol>
        </nav>
        <h1 class="mb-0"><i class="bi bi-people me-2"></i>Perangkat Desa</h1>
    </div>
</div>

<div class="container py-5">
    @if($officials->count())

        {{-- Kepala Desa (urutan 1) --}}
        @php $kepala = $officials->firstWhere('sort_order', 1) ?? $officials->first(); @endphp
        <div class="text-center mb-5">
            <div class="d-inline-block">
                @if($kepala->photo)
                    <img src="{{ Storage::url($kepala->photo) }}" alt="{{ $kepala->name }}"
                         class="rounded-circle border border-4 mb-3"
                         style="width:140px;height:140px;object-fit:cover;border-color:var(--primary)!important">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:140px;height:140px;background:var(--primary-light);border:4px solid var(--primary)">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:var(--primary)"></i>
                    </div>
                @endif
                <div class="fw-700 fs-5">{{ $kepala->name }}</div>
                <div class="badge" style="background:var(--primary)">{{ $kepala->position }}</div>
                @if($kepala->biography)
                    <p class="text-muted small mt-2 mx-auto" style="max-width:400px">{{ $kepala->biography }}</p>
                @endif
            </div>
        </div>

        {{-- Sekretariat --}}
        @php $perangkat = $officials->where('sort_order', '>', 1)->values(); @endphp
        @if($perangkat->count())
            <div class="section-header">
                <div class="section-label">Perangkat</div>
                <h2 class="section-title">Aparat & Perangkat Desa</h2>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach($perangkat as $official)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center p-3 h-100 official-card">
                        @if($official->photo)
                            <img src="{{ Storage::url($official->photo) }}" alt="{{ $official->name }}" class="photo">
                        @else
                            <div class="no-photo mx-auto">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endif
                        <div class="fw-600 mb-1">{{ $official->name }}</div>
                        <div class="badge-category">{{ $official->position }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="bi bi-people fs-1 text-muted"></i>
            <p class="text-muted mt-3">Data perangkat desa belum tersedia.</p>
        </div>
    @endif
</div>
@endsection
