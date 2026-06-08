<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('meta_title', site_setting('company_name', config('kimchi.company_name')))</title>
    <meta name="description" content="@yield('meta_description', config('kimchi.seo.description'))">
    <meta property="og:title" content="@yield('meta_title', config('kimchi.seo.title'))">
    <meta property="og:description" content="@yield('meta_description', config('kimchi.seo.description'))">
    <meta property="og:image" content="{{ url(config('kimchi.seo.image')) }}">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#243B63">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light-gray">
    <div class="page-loader" aria-hidden="true">
        <div class="page-loader-card">
            <img src="{{ site_logo() }}" alt="Kimchi Foods" class="page-loader-logo">
            <div class="spinner-border text-warning mt-3" role="status"></div>
        </div>
    </div>

    <x-navbar />

    <main>
        <x-alert />
        @yield('content')
    </main>

    <x-footer />
    <x-whatsapp-button />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
