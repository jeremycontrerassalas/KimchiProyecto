@extends('layouts.app')

@section('meta_title', 'Mi panel | ' . config('kimchi.company_name'))

@section('content')
<section class="page-header py-5 text-white">
    <div class="container py-4">
        <h1 class="fw-bold mb-2">Mi panel</h1>
        <p class="mb-0">Bienvenido, {{ $user?->name }}.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="info-box h-100">
                    <h5>Datos personales</h5>
                    <p class="mb-1"><strong>Nombre:</strong> {{ $user?->name }}</p>
                    <p class="mb-1"><strong>Correo:</strong> {{ $user?->email }}</p>
                    <p class="mb-0"><strong>Rol:</strong> {{ (int) $user?->role === 1 ? 'Administrador' : 'Usuario' }}</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-box h-100">
                    <h5>Historial de pedidos</h5>
                    <p class="mb-0">No hay historial disponible todavía. Cuando se agregue el módulo de pedidos, aparecerá aquí.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-box h-100">
                    <h5>Acciones rápidas</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('menu') }}" class="btn btn-outline-primary">Ver menú</a>
                        <a href="{{ route('contact') }}" class="btn btn-warning">Contactar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection