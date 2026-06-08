@extends('layouts.app')

@section('meta_title', 'Mi Cuenta | ' . config('kimchi.company_name'))
@section('meta_description', 'Accede a tu cuenta, crea una nueva o recupera tu contraseña en Kimchi Foods.')

@section('content')
<div class="account-page-shell">
    <div class="account-hero py-5 text-white text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-2">Bienvenido a Kimchi Foods</h1>
            <p class="lead text-white-75">Una experiencia cálida, cercana y diseñada solo para ti.</p>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-xl-6">
                    <div class="account-card shadow-lg border-0 rounded-5 overflow-hidden">
                        <!-- Tabs Navigation -->
                        <div class="account-tabs-nav">
                            <button type="button" class="account-tab-btn {{ $tab === 'login' ? 'active' : '' }}" data-tab="login">
                                <i class="fa-solid fa-right-to-bracket me-2"></i>Iniciar sesión
                            </button>
                            <button type="button" class="account-tab-btn {{ $tab === 'register' ? 'active' : '' }}" data-tab="register">
                                <i class="fa-solid fa-user-plus me-2"></i>Crear cuenta
                            </button>
                            <button type="button" class="account-tab-btn {{ $tab === 'forgot' ? 'active' : '' }}" data-tab="forgot">
                                <i class="fa-solid fa-key me-2"></i>Recuperar
                            </button>
                        </div>

                        <!-- Tab Content -->
                        <div class="account-tabs-content p-4 p-md-5">
                            @if ($errors->any())
                                <div class="alert alert-danger border-0 shadow-soft mb-4">
                                    <strong>{{ $errors->first() }}</strong>
                                </div>
                            @endif

                            @if (session('status'))
                                <div class="alert alert-success border-0 shadow-soft mb-4">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <!-- Login Tab -->
                            <div class="account-tab-pane {{ $tab === 'login' ? 'active' : '' }}" data-tab-id="login">
                                <div class="mb-4">
                                    <span class="section-kicker">Bienvenido de vuelta</span>
                                    <h2 class="fw-bold mb-1">Iniciar sesión</h2>
                                    <p class="text-secondary mb-0">Ingresa con tu correo para continuar.</p>
                                </div>

                                <form method="POST" action="{{ route('login.store') }}" class="row g-3">
                                    @csrf
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Correo electrónico</label>
                                        <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email') }}" required autofocus placeholder="tu@correo.com">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Contraseña</label>
                                        <input type="password" name="password" class="form-control form-control-lg auth-input" required placeholder="••••••••">
                                    </div>
                                    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                                            <label class="form-check-label" for="remember">Recordarme</label>
                                        </div>
                                        <button type="button" class="account-tab-trigger btn btn-link p-0 text-decoration-none auth-link" data-target="forgot">¿Olvidaste la contraseña?</button>
                                    </div>
                                    <div class="col-12 d-grid mt-3">
                                        <button class="btn btn-primary btn-lg shadow-soft fw-semibold" type="submit">
                                            <i class="fa-solid fa-right-to-bracket me-2"></i>Entrar
                                        </button>
                                    </div>
                                    <div class="col-12 text-center">
                                        <small class="text-secondary">¿No tienes cuenta? <button type="button" class="account-tab-trigger btn btn-link p-0 auth-link fw-semibold" data-target="register">Crea una aquí</button></small>
                                    </div>
                                    <div class="col-12">
                                        <div class="small text-secondary text-center border-top pt-3">
                                            Demo: admin@kimchifoods.com / admin123
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Register Tab -->
                            <div class="account-tab-pane {{ $tab === 'register' ? 'active' : '' }}" data-tab-id="register">
                                <div class="mb-4">
                                    <span class="section-kicker">Familia Kimchi</span>
                                    <h2 class="fw-bold mb-1">Crear cuenta</h2>
                                    <p class="text-secondary mb-0">Únete a nuestra comunidad de amantes de la comida coreana.</p>
                                </div>

                                <form method="POST" action="{{ route('register.store') }}" class="row g-3">
                                    @csrf
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Nombre completo</label>
                                        <input type="text" name="name" class="form-control form-control-lg auth-input" value="{{ old('name') }}" required placeholder="Tu nombre completo">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Correo electrónico</label>
                                        <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email') }}" required placeholder="tu@correo.com">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Contraseña</label>
                                        <input type="password" name="password" class="form-control form-control-lg auth-input" required placeholder="••••••••">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Confirmar contraseña</label>
                                        <input type="password" name="password_confirmation" class="form-control form-control-lg auth-input" required placeholder="••••••••">
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" required id="terms">
                                            <label class="form-check-label small" for="terms">
                                                Acepto los términos y condiciones de Kimchi Foods
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12 d-grid mt-3">
                                        <button class="btn btn-primary btn-lg shadow-soft fw-semibold" type="submit">
                                            <i class="fa-solid fa-user-plus me-2"></i>Crear mi cuenta
                                        </button>
                                    </div>
                                    <div class="col-12 text-center">
                                        <small class="text-secondary">¿Ya tienes cuenta? <button type="button" class="account-tab-trigger btn btn-link p-0 auth-link fw-semibold" data-target="login">Inicia sesión</button></small>
                                    </div>
                                </form>
                            </div>

                            <!-- Forgot Password Tab -->
                            <div class="account-tab-pane {{ $tab === 'forgot' ? 'active' : '' }}" data-tab-id="forgot">
                                <div class="mb-4">
                                    <span class="section-kicker">Recuperación</span>
                                    <h2 class="fw-bold mb-1">Recuperar contraseña</h2>
                                    <p class="text-secondary mb-0">Te enviaremos un enlace seguro para restablecer tu contraseña.</p>
                                </div>

                                <form method="POST" action="{{ route('password.email') }}" class="row g-3">
                                    @csrf
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Correo electrónico</label>
                                        <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email') }}" required autofocus placeholder="tu@correo.com">
                                    </div>
                                    <div class="col-12 d-grid mt-3">
                                        <button class="btn btn-primary btn-lg shadow-soft fw-semibold" type="submit">
                                            <i class="fa-solid fa-envelope me-2"></i>Enviar enlace de recuperación
                                        </button>
                                    </div>
                                    <div class="col-12 text-center">
                                        <small class="text-secondary">
                                            <button type="button" class="account-tab-trigger btn btn-link p-0 auth-link fw-semibold" data-target="login">Volver al login</button>
                                        </small>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4 text-secondary small">
                        <p class="mb-0">
                            <i class="fa-solid fa-shield-halved me-1" style="color: var(--primary-orange);"></i>
                            Tu información está protegida
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('.account-tab-btn');
    const tabPanes = document.querySelectorAll('.account-tab-pane');
    const tabTriggers = document.querySelectorAll('.account-tab-trigger');

    function switchTab(tabId) {
        // Hide all panes
        tabPanes.forEach(pane => {
            pane.classList.remove('active');
        });

        // Remove active class from all buttons
        tabBtns.forEach(btn => {
            btn.classList.remove('active');
        });

        // Show target pane
        const targetPane = document.querySelector(`[data-tab-id="${tabId}"]`);
        if (targetPane) {
            targetPane.classList.add('active');
        }

        // Activate target button
        const targetBtn = document.querySelector(`[data-tab="${tabId}"]`);
        if (targetBtn) {
            targetBtn.classList.add('active');
        }

        // Update URL without page reload
        window.history.replaceState({}, '', `/cuenta?tab=${tabId}`);
    }

    // Tab button click handlers
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            switchTab(this.dataset.tab);
        });
    });

    // Tab trigger links (like "forgot password", "create account" from within forms)
    tabTriggers.forEach(trigger => {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            switchTab(this.dataset.target);
        });
    });
});
</script>
@endpush
@endsection
