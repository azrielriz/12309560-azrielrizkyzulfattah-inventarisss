<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- ============================== --}}
    {{-- META TAGS --}}
    {{-- ============================== --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Inventory Management System - Sistem manajemen inventaris barang SMK Wikrama Bogor yang modern dan efisien.">
    <meta name="author" content="SMK Wikrama Bogor">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inventaris - SMK Wikrama Bogor')</title>

    {{-- ============================== --}}
    {{-- FONTS --}}
    {{-- ============================== --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- ============================== --}}
    {{-- CSS LIBRARIES --}}
    {{-- ============================== --}}
    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- AOS - Animate On Scroll --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- ============================== --}}
    {{-- CUSTOM CSS --}}
    {{-- ============================== --}}
    <link href="{{ asset('assets/css/landing.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body>
    {{-- Page Preloader --}}
    <div id="pageLoader" class="page-loader">
        <div class="loader-spinner"></div>
    </div>

    {{-- Main Content --}}
    @yield('content')

    {{-- Back to Top --}}
    <button id="backToTop" class="btn-back-top" aria-label="Back to top">
        <i class="bi bi-chevron-up"></i>
    </button>

    {{-- ============================== --}}
    {{-- JS LIBRARIES --}}
    {{-- ============================== --}}
    {{-- Bootstrap 5.3 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- AOS - Animate On Scroll --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60
        });
    </script>

    {{-- ============================== --}}
    {{-- CUSTOM JS --}}
    {{-- ============================== --}}
    <script src="{{ asset('assets/js/landing.js') }}"></script>

    @stack('scripts')
</body>

</html>
