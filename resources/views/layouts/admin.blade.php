<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('meta_title', 'Panel Administrativo | ' . site_setting('company_name', config('kimchi.company_name')))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body class="admin-shell bg-light-gray">
    <div class="d-flex flex-column flex-lg-row min-vh-100">
        <aside class="admin-sidebar p-3 p-lg-4">
            <a href="{{ route('admin.dashboard') }}" class="brand d-flex align-items-center gap-3 mb-4 text-decoration-none text-white">
                <img src="{{ site_logo() }}" alt="Logo" class="admin-logo">
                <div>
                    <div class="fw-bold">Kimchi Foods</div>
                    <small class="opacity-75">Panel administrativo</small>
                </div>
            </a>
            <nav class="nav flex-column gap-1">
                <a class="nav-link admin-nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.categories.index') }}"><i class="fa-solid fa-tags me-2"></i>Categorías</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.products.index') }}"><i class="fa-solid fa-bowl-food me-2"></i>Productos</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.gallery.index') }}"><i class="fa-solid fa-image me-2"></i>Galería</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.testimonials.index') }}"><i class="fa-solid fa-quote-left me-2"></i>Testimonios</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.contacts.index') }}"><i class="fa-solid fa-envelope me-2"></i>Mensajes</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.users.index') }}"><i class="fa-solid fa-users me-2"></i>Usuarios</a>
                <a class="nav-link admin-nav-link" href="{{ route('admin.settings.edit') }}"><i class="fa-solid fa-gear me-2"></i>Configuración</a>
            </nav>
        </aside>

        <div class="flex-grow-1">
            <header class="admin-topbar bg-white border-bottom px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-0">@yield('page_title', 'Dashboard')</h1>
                    <small class="text-muted">Gestión de Kimchi Foods</small>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge text-bg-primary">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Salir</button>
                    </form>
                </div>
            </header>

            <main class="p-3 p-lg-4">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
