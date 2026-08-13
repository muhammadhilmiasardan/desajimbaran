<footer class="footer bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            {{-- Kolom 1: Identitas --}}
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    @if($logoUrl = \App\Models\Setting::get('logo_url'))
                        <img src="{{ $logoUrl }}" alt="Logo Desa" style="width:50px; height:auto; object-fit:contain; flex-shrink:0">
                    @else
                        <div class="brand-icon-footer d-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:var(--primary);color:#fff;font-weight:700;font-size:1.2rem;flex-shrink:0">J</div>
                    @endif
                    <div>
                        <div class="fw-700 fs-6">Desa Jimbaran</div>
                        <div class="text-white-50 small">Kec. Bandungan, Kab. Semarang</div>
                    </div>
                </div>
                <p class="text-white-50 small">
                    {{ \App\Models\Setting::get('alamat', 'Jl. Jimbaran Tegalpanas No.1, Kluwihan, Jimbaran, Kec. Bandungan, Kab. Semarang, Jawa Tengah 50661') }}
                </p>
                {{-- Sosmed --}}
                <div class="d-flex gap-2 mt-3">
                    @if($ig = \App\Models\Setting::get('instagram'))
                        <a href="https://instagram.com/{{ ltrim($ig, '@') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle p-1" style="width:34px;height:34px;line-height:1.4">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if($tt = \App\Models\Setting::get('tiktok'))
                        <a href="https://tiktok.com/@{{ ltrim($tt, '@') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle p-1" style="width:34px;height:34px;line-height:1.4">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    @endif
                    @if($fb = \App\Models\Setting::get('facebook'))
                        <a href="{{ $fb }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light rounded-circle p-1" style="width:34px;height:34px;line-height:1.4">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Kolom 2: Tautan Cepat --}}
            <div class="col-6 col-lg-2">
                <h6 class="fw-600 text-white mb-3">Tautan Cepat</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-1"><a href="{{ route('beranda') }}" class="text-white-50 text-decoration-none hover-white">Beranda</a></li>
                    <li class="mb-1"><a href="{{ route('profil.sejarah') }}" class="text-white-50 text-decoration-none">Profil Desa</a></li>
                    <li class="mb-1"><a href="{{ route('informasi.berita') }}" class="text-white-50 text-decoration-none">Berita</a></li>
                    <li class="mb-1"><a href="{{ route('informasi.pengumuman') }}" class="text-white-50 text-decoration-none">Pengumuman</a></li>
                    <li class="mb-1"><a href="{{ route('potensi.index') }}" class="text-white-50 text-decoration-none">Potensi Desa</a></li>
                    <li class="mb-1"><a href="{{ route('galeri') }}" class="text-white-50 text-decoration-none">Galeri</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Layanan --}}
            <div class="col-6 col-lg-2">
                <h6 class="fw-600 text-white mb-3">Layanan</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-1"><a href="{{ route('dokumen') }}" class="text-white-50 text-decoration-none">Dokumen Publik</a></li>
                    <li class="mb-1"><a href="{{ route('kontak') }}" class="text-white-50 text-decoration-none">Aspirasi Masyarakat</a></li>
                    <li class="mb-1"><a href="{{ route('kontak') }}" class="text-white-50 text-decoration-none">Kontak Desa</a></li>
                    <li class="mb-1"><a href="/admin" class="text-white-50 text-decoration-none">Login Admin</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak --}}
            <div class="col-lg-4">
                <h6 class="fw-600 text-white mb-3">Jam Pelayanan</h6>
                <p class="text-white-50 small mb-1">
                    <i class="bi bi-clock me-1"></i>
                    {{ \App\Models\Setting::get('jam_pelayanan', 'Senin – Jumat, 08.00–15.00 WIB') }}
                </p>
                @if($telp = \App\Models\Setting::get('telepon'))
                    <p class="text-white-50 small mb-1"><i class="bi bi-telephone me-1"></i> {{ $telp }}</p>
                @endif
                @if($email = \App\Models\Setting::get('email'))
                    <p class="text-white-50 small mb-1"><i class="bi bi-envelope me-1"></i> {{ $email }}</p>
                @endif
                @if($maps = \App\Models\Setting::get('maps_url'))
                    <a href="{{ $maps }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light mt-2">
                        <i class="bi bi-geo-alt me-1"></i>Lihat di Google Maps
                    </a>
                @endif
            </div>
        </div>

        <hr class="border-white border-opacity-10 mt-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
            <span>{{ \App\Models\Setting::get('teks_footer', '© ' . date('Y') . ' Desa Jimbaran. Hak cipta dilindungi undang-undang.') }}</span>
            <span class="mt-2 mt-md-0">Dikembangkan untuk KKN Desa Jimbaran</span>
        </div>
    </div>
</footer>
