<nav class="navbar navbar-expand-lg navbar-dark kimchi-navbar sticky-top shadow-sm">
    <div class="container py-2">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ site_logo() }}" alt="Kimchi Foods" class="brand-logo">
            <span>{{ site_setting('company_name', config('kimchi.company_name')) }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contacto</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('faq') }}">FAQ</a></li>
            </ul>
            <div class="ms-lg-3 mt-3 mt-lg-0">
                @auth
                    <div class="nav-user-dropdown dropdown">
                        <button class="btn btn-outline-light fw-semibold dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user-circle me-2"></i>{{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-id-card me-2" style="color: var(--primary-blue);"></i>Mi Perfil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-gear me-2" style="color: var(--primary-orange);"></i>Configuración
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-shopping-bag me-2" style="color: var(--primary-blue);"></i>Mis Pedidos
                                </a>
                            </li>
                            @if (Auth::user()->isAdmin())
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fa-solid fa-lock me-2" style="color: var(--primary-orange);"></i>Panel Administrativo
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fa-solid fa-sign-out-alt me-2"></i>Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('account') }}" class="btn btn-light fw-semibold">
                        <i class="fa-solid fa-user me-2"></i>Cuenta
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
