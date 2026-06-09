@extends('layouts.app')

@section('meta_title', '403 Acceso denegado')

@section('content')
<section class="py-5">
    <div class="container text-center">
        <div class="card border-0 shadow-sm py-5">
            <div class="card-body">
                <h1 class="display-1 mb-3">403</h1>
                <h2 class="mb-3">Acceso denegado</h2>
                <p class="lead text-muted mb-4">No tienes permisos para acceder a esta sección.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
            </div>
        </div>
    </div>
</section>
@endsection
