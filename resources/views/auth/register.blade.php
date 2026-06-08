@extends('layouts.auth')

@section('meta_title', 'Registro | ' . config('kimchi.company_name'))
@section('auth_title', 'Únete a la familia Kimchi')
@section('auth_subtitle', 'Crea tu cuenta y disfruta una experiencia más cercana y personalizada.')
@section('auth_kicker', 'Registro')
@section('auth_heading', 'Crear cuenta')
@section('auth_description', 'Los nuevos usuarios se crean como usuario normal con role 0.')

@section('content')
    <form method="POST" action="{{ route('register.store') }}" class="row g-3">
        @csrf
        <div class="col-12">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control form-control-lg auth-input" value="{{ old('name') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control form-control-lg auth-input" value="{{ old('email') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control form-control-lg auth-input" required>
        </div>
        <div class="col-12">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="form-control form-control-lg auth-input" required>
        </div>
        <div class="col-12 d-grid mt-2">
            <button class="btn btn-primary btn-lg shadow-soft" type="submit">Crear cuenta</button>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
            <span class="text-secondary">¿Ya tienes cuenta?</span>
            <a href="{{ route('login') }}" class="auth-link fw-semibold">Iniciar sesión</a>
        </div>
    </form>
@endsection
