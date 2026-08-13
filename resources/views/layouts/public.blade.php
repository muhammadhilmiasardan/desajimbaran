<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Website resmi Desa Jimbaran, Kecamatan Bandungan, Kabupaten Semarang, Jawa Tengah.')">
    <meta property="og:title" content="@yield('title', 'Desa Jimbaran') – Website Resmi Desa Jimbaran">
    <meta property="og:description" content="@yield('meta_description', 'Website resmi Desa Jimbaran, Kecamatan Bandungan, Kabupaten Semarang.')">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ url()->current() }}">

    <title>@yield('title', 'Beranda') – Desa Jimbaran</title>

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/public.css') }}?v={{ time() }}">
    @stack('styles')
</head>
<body>

    {{-- NAVBAR --}}
    @include('layouts.partials.navbar')

    {{-- MAIN CONTENT --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.partials.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
