@extends('layouts.admin')

@section('page_title', 'Galería')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Nueva imagen</a>
</div>

<div class="row g-4">
    @forelse($items as $item)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset($item->image) }}" class="card-img-top object-fit-cover" style="height: 220px;" alt="{{ $item->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->title }}</h5>
                    <p class="text-muted mb-3">{{ $item->category }}</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-outline-primary btn-sm">Editar</a>
                        <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar imagen?')">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-secondary">No hay imágenes en la galería.</div>
    @endforelse
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
