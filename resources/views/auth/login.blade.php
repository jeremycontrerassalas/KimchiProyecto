@extends('layouts.auth')

@section('meta_title', 'Iniciar sesión | ' . config('kimchi.company_name'))
@section('auth_title', 'Inicia sesión y sigue dentro de Kimchi')
@section('auth_subtitle', 'Accede a tu espacio sin perder la identidad visual de la marca.')
@section('auth_kicker', 'Bienvenido de vuelta')
@section('auth_heading', 'Iniciar sesión')
@section('auth_description', 'Ingresa con tu correo para continuar navegando en la experiencia Kimchi Foods.')

@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="row g-3">
        @csrf
        <div class="col-12">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="col-12">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control form-control-lg auth-input" required>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">Recordarme</label>
            </div>
            <a href="{{ route('password.request') }}" class="text-decoration-none auth-link">¿Olvidaste tu contraseña?</a>
        </div>
        <div class="col-12 d-grid mt-2">
            <button class="btn btn-primary btn-lg shadow-soft" type="submit">Entrar</button>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
            <span class="text-secondary">¿No tienes cuenta?</span>
            <a href="{{ route('register') }}" class="auth-link fw-semibold">Crear cuenta</a>
        </div>
        <div class="col-12">
            <div class="small text-secondary">Admin: admin@kimchifoods.com / admin123</div>
        </div>
    </form>
@endsection