<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Komite SPKN — Badan Pemeriksa Keuangan RI')</title>
    <meta name="description" content="Komite SPKN menjaga mutu Standar Pemeriksaan Keuangan Negara agar tetap relevan, akuntabel, dan mudah diikuti oleh setiap pemeriksa di lapangan.">

    <!-- Google Fonts: Plus Jakarta Sans (opsional, ada fallback system font di scss) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap + custom SCSS di-compile Vite dari resources/css/app.scss -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>