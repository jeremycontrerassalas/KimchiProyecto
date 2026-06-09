@extends('layouts.admin')

@section('page_title', 'Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Nuevo producto</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Destacado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->image ? asset($product->image) : asset('assets/images/product-placeholder.svg') }}" alt="{{ $product->name }}" class="rounded object-fit-cover" width="56" height="56">
                                <div>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <small class="text-muted">{{ $product->slug }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name }}</td>
                        <td>{{ currency_format($product->price) }}</td>
                        <td><span class="badge {{ $product->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status ? 'Activo' : 'Inactivo' }}</span></td>
                        <td><span class="badge {{ $product->featured ? 'text-bg-warning' : 'text-bg-light' }}">{{ $product->featured ? 'Sí' : 'No' }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar producto?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4">No hay productos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
