@extends('layouts.public')

@section('title', 'Kontak & Aspirasi')
@section('meta_description', 'Hubungi Desa Jimbaran atau kirimkan aspirasi Anda melalui formulir online.')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="mb-0"><i class="bi bi-envelope me-2"></i>Kontak & Aspirasi</h1>
    </div>
</div>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="row g-5">
        {{-- Form Aspirasi --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h2 class="fs-5 fw-700 mb-1">Kirim Aspirasi</h2>
                <p class="text-muted small mb-4">Sampaikan saran, pertanyaan, atau pengaduan Anda kepada perangkat desa.</p>

                <form action="{{ route('kontak.kirim') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Nama Anda" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Nomor HP / Email <span class="text-danger">*</span></label>
                            <input type="text" name="contact" class="form-control @error('contact') is-invalid @enderror"
                                   placeholder="0812xxxxxxx atau email@..." value="{{ old('contact') }}" required>
                            @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600 small">Subjek <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                                   placeholder="Topik pesan Anda" value="{{ old('subject') }}" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600 small">Isi Pesan <span class="text-danger">*</span></label>
                            <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror"
                                      placeholder="Tulis aspirasi atau pertanyaan Anda..." required>{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input @error('consent') is-invalid @enderror"
                                       type="checkbox" name="consent" id="consent" value="1" {{ old('consent') ? 'checked' : '' }} required>
                                <label class="form-check-label small" for="consent">
                                    Saya menyetujui data yang saya berikan digunakan untuk keperluan pengelolaan aspirasi desa.
                                </label>
                                @error('consent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send me-2"></i>Kirim Pesan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Kontak --}}
        <div class="col-lg-5">
            <h2 class="fs-5 fw-700 mb-4">Informasi Kantor</h2>

            <div class="d-flex flex-column gap-3">
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-2"
                         style="width:44px;height:44px;background:var(--primary-light)">
                        <i class="bi bi-geo-alt-fill text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-600 small mb-1">Alamat</div>
                        <div class="text-muted small">{{ \App\Models\Setting::get('alamat', 'Jl. Jimbaran Tegalpanas No.1, Kluwihan, Jimbaran, Kec. Bandungan, Kab. Semarang, Jawa Tengah 50661') }}</div>
                    </div>
                </div>

                @if($telp = \App\Models\Setting::get('telepon'))
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-2"
                         style="width:44px;height:44px;background:var(--primary-light)">
                        <i class="bi bi-telephone-fill text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-600 small mb-1">Telepon</div>
                        <div class="text-muted small">{{ $telp }}</div>
                    </div>
                </div>
                @endif

                @if($email = \App\Models\Setting::get('email'))
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-2"
                         style="width:44px;height:44px;background:var(--primary-light)">
                        <i class="bi bi-envelope-fill text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-600 small mb-1">Email</div>
                        <div class="text-muted small">{{ $email }}</div>
                    </div>
                </div>
                @endif

                <div class="d-flex gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-2"
                         style="width:44px;height:44px;background:var(--primary-light)">
                        <i class="bi bi-clock-fill text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-600 small mb-1">Jam Pelayanan</div>
                        <div class="text-muted small">{{ \App\Models\Setting::get('jam_pelayanan', 'Senin – Jumat, 08.00–15.00 WIB') }}</div>
                    </div>
                </div>
            </div>

            {{-- Media Sosial --}}
            <div class="mt-4">
                <h3 class="fs-6 fw-700 mb-3">Media Sosial</h3>
                <div class="d-flex flex-wrap gap-2">
                    @if($ig = \App\Models\Setting::get('instagram'))
                        <a href="https://instagram.com/{{ ltrim($ig, '@') }}" target="_blank"
                           class="btn btn-outline-secondary btn-sm rounded-pill">
                            <i class="bi bi-instagram me-1"></i>{{ $ig }}
                        </a>
                    @endif
                    @if($tt = \App\Models\Setting::get('tiktok'))
                        <a href="https://tiktok.com/@{{ ltrim($tt, '@') }}" target="_blank"
                           class="btn btn-outline-secondary btn-sm rounded-pill">
                            <i class="bi bi-tiktok me-1"></i>{{ $tt }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
