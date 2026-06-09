<nav class="navbar navbar-expand-lg navbar-dark kimchi-navbar">
    <div class="container py-3 py-lg-2">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ site_logo() }}" alt="Kimchi Foods" class="brand-logo">
            <span>{{ site_setting('company_name', config('kimchi.company_name')) }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu') || request()->routeIs('product.detail') ? 'active' : '' }}" href="{{ route('menu') }}">Menú</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galería</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('faq') ? 'active' : '' }}" href="{{ route('faq') }}">FAQ</a></li>
                @guest
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm btn-login">Cuenta</a>
                    </li>
                @endguest
                @auth
                    @if (auth()->user()->role === 1 && Route::has('admin.dashboard'))
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm btn-login">Panel Administrativo</a>
                        </li>
                    @else
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle btn btn-outline-light btn-sm btn-login d-flex align-items-center justify-content-center" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hola, {{ explode(' ', auth()->user()->name)[0] }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="accountDropdown">
                                <li><a class="dropdown-item" href="{{ route('account') }}">Mi Cuenta</a></li>
                                <li><a class="dropdown-item" href="{{ route('account') }}#orders">Mis Pedidos</a></li>
                                <li><a class="dropdown-item" href="{{ route('account') }}#favorites">Favoritos</a></li>
                                <li><a class="dropdown-item" href="{{ route('account') }}#profile">Configuración</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const navbar = document.querySelector('.kimchi-navbar');
                if (!navbar) return;

                let lastScroll = window.pageYOffset;
                const scrollThreshold = 70;
                const delta = 8;

                const updateNavbar = () => {
                    const currentScroll = window.pageYOffset;
                    if (Math.abs(currentScroll - lastScroll) <= delta) return;

                    if (currentScroll <= scrollThreshold) {
                        navbar.classList.remove('navbar-shrink', 'navbar-hidden');
                    } else {
                        navbar.classList.add('navbar-shrink');
                        if (currentScroll > lastScroll) {
                            navbar.classList.add('navbar-hidden');
                        } else {
                            navbar.classList.remove('navbar-hidden');
                        }
                    }

                    lastScroll = currentScroll;
                };

                window.addEventListener('scroll', () => requestAnimationFrame(updateNavbar));
            });
        </script>
    @endpush
@endonce
