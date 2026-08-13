<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        {{-- Brand --}}
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('beranda') }}">
            @if($logoUrl = \App\Models\Setting::get('logo_url'))
                <img src="{{ $logoUrl }}" alt="Logo Desa Jimbaran" style="height: 45px; width: auto; max-width: 180px; object-fit: contain;" class="d-inline-block">
            @else
                <div class="brand-icon d-flex align-items-center justify-content-center rounded-circle" style="width:40px;height:40px;background:var(--primary);color:#fff;font-weight:700;font-size:1.1rem;">J</div>
            @endif
            <div class="lh-sm">
                <div class="fw-700 text-dark" style="font-size:.95rem;line-height:1.1">Desa Jimbaran</div>
                <div class="text-muted" style="font-size:.7rem">Kec. Bandungan, Kab. Semarang</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active fw-600 text-primary' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('profil.*') ? 'active fw-600 text-primary' : '' }}" href="#" role="button" data-bs-toggle="dropdown">Profil Desa</a>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('profil.sejarah') }}">Sejarah Desa</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil.visi-misi') }}">Visi dan Misi</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil.geografis') }}">Kondisi Geografis</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil.demografi') }}">Demografi</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil.struktur') }}">Struktur Organisasi</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('pemerintahan.*') ? 'active fw-600 text-primary' : '' }}" href="#" role="button" data-bs-toggle="dropdown">Pemerintahan</a>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('pemerintahan.perangkat') }}">Perangkat Desa</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('informasi.*') ? 'active fw-600 text-primary' : '' }}" href="#" role="button" data-bs-toggle="dropdown">Informasi</a>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('informasi.berita') }}">Berita</a></li>
                        <li><a class="dropdown-item" href="{{ route('informasi.pengumuman') }}">Pengumuman</a></li>
                        <li><a class="dropdown-item" href="{{ route('informasi.agenda') }}">Agenda</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('potensi.*') ? 'active fw-600 text-primary' : '' }}" href="{{ route('potensi.index') }}">Potensi Desa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active fw-600 text-primary' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dokumen') ? 'active fw-600 text-primary' : '' }}" href="{{ route('dokumen') }}">Dokumen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-600 text-primary' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
