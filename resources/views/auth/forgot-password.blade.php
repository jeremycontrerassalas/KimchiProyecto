@extends('layouts.auth')

@section('meta_title', 'Recuperar contraseña | ' . config('kimchi.company_name'))
@section('auth_title', 'Recupera tu acceso sin salir del universo Kimchi')
@section('auth_subtitle', 'Te enviaremos un enlace para restablecer tu contraseña de forma segura.')
@section('auth_kicker', 'Recuperación')
@section('auth_heading', 'Recuperar contraseña')
@section('auth_description', 'Introduce tu correo y te enviaremos el enlace de restablecimiento.')

@section('content')
    <form method="POST" action="{{ route('password.email') }}" class="row g-3">
        @csrf
        <div class="col-12">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="col-12 d-grid mt-2">
            <button class="btn btn-primary btn-lg shadow-soft" type="submit">Enviar enlace</button>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
            <a href="{{ route('login') }}" class="auth-link fw-semibold">Volver al login</a>
            <a href="{{ route('register') }}" class="auth-link fw-semibold">Crear cuenta</a>
        </div>
    </form>
@endsection
