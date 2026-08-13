@extends('layouts.public')

@section('title', 'Agenda Kegiatan')
@section('meta_description', 'Jadwal agenda dan kegiatan Desa Jimbaran.')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small" style="opacity:.8">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Agenda</li>
            </ol>
        </nav>
        <h1 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Agenda Kegiatan</h1>
    </div>
</div>

<div class="container py-5">
    @if($agendas->count())
        <div class="row g-4">
            @foreach($agendas as $agenda)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    @if($agenda->image)
                        <img src="{{ Storage::url($agenda->image) }}" alt="{{ $agenda->title }}"
                             class="card-img-top" style="height:180px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        {{-- Tanggal badge --}}
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="text-center p-2 rounded-2" style="background:var(--primary-light);min-width:54px">
                                <div class="fw-700 fs-5 lh-1 text-primary">{{ $agenda->start_at->format('d') }}</div>
                                <div class="small text-primary text-uppercase fw-600">{{ $agenda->start_at->translatedFormat('M Y') }}</div>
                            </div>
                            <div>
                                <div class="fw-700 lh-sm">{{ $agenda->title }}</div>
                                <div class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $agenda->start_at->format('H:i') }} WIB</div>
                            </div>
                        </div>
                        @if($agenda->location)
                            <p class="small text-muted mb-2"><i class="bi bi-geo-alt me-1 text-primary"></i>{{ $agenda->location }}</p>
                        @endif
                        @if($agenda->description)
                            <p class="small text-muted mb-0">{{ Str::limit(strip_tags($agenda->description), 100) }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $agendas->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-calendar-x fs-1 text-muted"></i>
            <p class="text-muted mt-3">Tidak ada agenda mendatang saat ini.</p>
        </div>
    @endif
</div>
@endsection
