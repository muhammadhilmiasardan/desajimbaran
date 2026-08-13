@extends('layouts.public')

@section('title', 'Dokumen Publik')
@section('meta_description', 'Dokumen resmi dan publik Desa Jimbaran: peraturan, laporan, dan administrasi.')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="mb-0"><i class="bi bi-folder2-open me-2"></i>Dokumen Publik</h1>
    </div>
</div>

<div class="container py-5">
    {{-- Filter & Search --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control" placeholder="Cari dokumen..." value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach(['peraturan' => 'Peraturan Desa', 'laporan' => 'Laporan', 'administrasi' => 'Administrasi', 'pengumuman' => 'Pengumuman', 'lainnya' => 'Lainnya'] as $val => $label)
                    <option value="{{ $val }}" {{ request('kategori') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    @if($documents->count())
        <div class="d-flex flex-column gap-3">
            @foreach($documents as $doc)
            <div class="doc-item">
                <div class="doc-icon">
                    <i class="bi {{ str_ends_with($doc->original_filename ?? '', '.pdf') ? 'bi-file-earmark-pdf-fill text-danger' : 'bi-file-earmark-text-fill' }}"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-600">{{ $doc->title }}</div>
                    <div class="d-flex flex-wrap gap-3 mt-1 small text-muted">
                        <span class="badge-category">{{ match($doc->category) {
                            'peraturan' => 'Peraturan', 'laporan' => 'Laporan', 'administrasi' => 'Administrasi', 'pengumuman' => 'Pengumuman', default => 'Lainnya'
                        } }}</span>
                        @if($doc->published_at)
                            <span><i class="bi bi-calendar3 me-1"></i>{{ $doc->published_at->translatedFormat('d F Y') }}</span>
                        @endif
                        @if($doc->original_filename)
                            <span><i class="bi bi-file me-1"></i>{{ $doc->original_filename }}</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('dokumen.download', $doc) }}" class="btn btn-sm btn-primary flex-shrink-0">
                    <i class="bi bi-download me-1"></i>Unduh
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $documents->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-folder2 fs-1 text-muted"></i>
            <p class="text-muted mt-3">Belum ada dokumen yang tersedia.</p>
        </div>
    @endif
</div>
@endsection
