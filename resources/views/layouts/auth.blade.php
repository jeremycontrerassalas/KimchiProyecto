<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('meta_title', 'Kimchi Foods')</title>
    <meta name="theme-color" content="#243B63">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light-gray auth-shell">
    <div class="page-loader" aria-hidden="true">
        <div class="page-loader-card">
            <img src="{{ site_logo() }}" alt="Kimchi Foods" class="page-loader-logo">
            <div class="spinner-border text-warning mt-3" role="status"></div>
        </div>
    </div>

    <main class="auth-layout">
        <div class="container-fluid px-0">
            <div class="row g-0 min-vh-100 align-items-stretch">
                <div class="col-lg-6 auth-brand-panel d-none d-lg-flex flex-column justify-content-between p-5 text-white">
                    <div>
                        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none text-white mb-5">
                            <img src="{{ site_logo() }}" alt="Kimchi Foods" class="auth-brand-logo">
                            <div>
                                <div class="fw-bold fs-4">Kimchi Foods</div>
                                <small class="opacity-75">Ramen, corndogs y street food coreana</small>
                            </div>
                        </a>
                        <span class="auth-eyebrow">Familia Kimchi</span>
                        <h1 class="display-5 fw-bold mt-3 mb-3">@yield('auth_title', 'Sabor que invita a volver')</h1>
                        <p class="lead text-white-75 mb-4">@yield('auth_subtitle', 'Accede con una experiencia visual consistente, cercana y moderna.')</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="auth-feature-card glass-card">
                                    <i class="fa-solid fa-heart mb-2"></i>
                                    <h6 class="mb-1">Cercanía</h6>
                                    <p class="mb-0 small text-white-75">Una marca que se siente cálida y familiar.</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="auth-feature-card glass-card">
                                    <i class="fa-solid fa-bowl-food mb-2"></i>
                                    <h6 class="mb-1">Antojo</h6>
                                    <p class="mb-0 small text-white-75">Todo gira alrededor del deseo de comer.</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="auth-feature-card glass-card">
                                    <i class="fa-solid fa-wand-magic-sparkles mb-2"></i>
                                    <h6 class="mb-1">Diversión</h6>
                                    <p class="mb-0 small text-white-75">Microinteracciones ligeras y agradables.</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="auth-feature-card glass-card">
                                    <i class="fa-solid fa-shield-heart mb-2"></i>
                                    <h6 class="mb-1">Confianza</h6>
                                    <p class="mb-0 small text-white-75">Acceso claro y consistente en toda la plataforma.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="auth-illustration mt-5">
                        <img src="{{ asset('assets/images/hero-ramen.svg') }}" alt="Kimchi Foods" class="img-fluid rounded-4 shadow-lg auth-illustration-image">
                    </div>
                </div>

                <div class="col-lg-6 d-flex align-items-center justify-content-center p-3 p-md-5">
                    <div class="w-100 auth-form-wrap">
                        <div class="auth-mobile-brand d-lg-none mb-4">
                            <a href="{{ route('home') }}" class="text-decoration-none">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ site_logo() }}" alt="Kimchi Foods" class="auth-brand-logo">
                                    <div>
                                        <div class="fw-bold fs-4 text-primary-blue">Kimchi Foods</div>
                                        <small class="text-secondary">Ramen, corndogs y street food coreana</small>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="card border-0 shadow-lg rounded-5 auth-card overflow-hidden">
                            <div class="card-body p-4 p-md-5">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                                    <div>
                                        <span class="section-kicker">@yield('auth_kicker', 'Acceso a Kimchi')</span>
                                        <h2 class="fw-bold mb-1">@yield('auth_heading', 'Bienvenido')</h2>
                                        <p class="text-secondary mb-0">@yield('auth_description', 'Continúa dentro de la experiencia Kimchi Foods.')</p>
                                    </div>
                                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary rounded-pill">Volver</a>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger border-0 shadow-soft">{{ $errors->first() }}</div>
                                @endif

                                @if (session('status'))
                                    <div class="alert alert-success border-0 shadow-soft">{{ session('status') }}</div>
                                @endif

                                @yield('content')
                            </div>
                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2 mt-3 small text-secondary">
                            <span>Experiencia consistente Kimchi Foods</span>
                            <span>Soporte visual premium</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
