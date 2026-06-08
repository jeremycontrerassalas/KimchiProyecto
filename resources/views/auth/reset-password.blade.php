@extends('layouts.auth')

@section('meta_title', 'Nueva contraseña | ' . config('kimchi.company_name'))
@section('auth_title', 'Crea una nueva contraseña')
@section('auth_subtitle', 'Vuelve a entrar con una contraseña nueva y segura.')
@section('auth_kicker', 'Restablecer')
@section('auth_heading', 'Nueva contraseña')
@section('auth_description', 'Escribe tu nueva contraseña para recuperar el acceso.')

@section('content')
    <form method="POST" action="{{ route('password.update') }}" class="row g-3">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="col-12">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email', $email) }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" name="password" class="form-control form-control-lg auth-input" required>
        </div>
        <div class="col-12">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="form-control form-control-lg auth-input" required>
        </div>
        <div class="col-12 d-grid mt-2">
            <button class="btn btn-primary btn-lg shadow-soft" type="submit">Actualizar contraseña</button>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
            <a href="{{ route('login') }}" class="auth-link fw-semibold">Volver al login</a>
            <a href="{{ route('register') }}" class="auth-link fw-semibold">Crear cuenta</a>
        </div>
    </form>
@endsection
