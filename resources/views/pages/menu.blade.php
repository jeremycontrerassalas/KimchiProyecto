@extends('layouts.app')

@section('meta_title', 'Menú | ' . config('kimchi.company_name'))
@section('meta_description', 'Explora el menú digital de Kimchi Foods con buscador y filtro por categorías.')

@section('content')
<section class="page-header py-5 text-white">
    <div class="container py-4">
        <h1 class="fw-bold mb-2">Menú Digital</h1>
        <p class="mb-0">Busca, filtra y pide directamente por WhatsApp.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form class="row g-3 mb-4" method="GET" action="{{ route('menu') }}">
            <div class="col-md-6">
                <input type="search" name="search" value="{{ $search }}" class="form-control form-control-lg" placeholder="Buscar ramen, corndogs, combos...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-lg">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($selectedCategory === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary btn-lg" type="submit">Filtrar</button>
            </div>
        </form>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-4">
                    <x-product-card :product="$product" />
                </div>
            @empty
                <div class="col-12 text-center text-secondary">No se encontraron productos con esos filtros.</div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection
