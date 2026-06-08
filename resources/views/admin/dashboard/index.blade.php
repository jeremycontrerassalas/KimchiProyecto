@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="admin-stat-card">
            <i class="fa-solid fa-users"></i>
            <h3>{{ $totalUsers ?? 0 }}</h3>
            <p>Usuarios</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-stat-card">
            <i class="fa-solid fa-bowl-food"></i>
            <h3>{{ $totalProducts }}</h3>
            <p>Productos</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-stat-card">
            <i class="fa-solid fa-tags"></i>
            <h3>{{ $totalCategories }}</h3>
            <p>Categorías</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-stat-card">
            <i class="fa-solid fa-quote-left"></i>
            <h3>{{ $totalTestimonials }}</h3>
            <p>Testimonios</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-stat-card">
            <i class="fa-solid fa-envelope"></i>
            <h3>{{ $totalContacts }}</h3>
            <p>Mensajes</p>
        </div>
    </div>
</div>
@endsection
