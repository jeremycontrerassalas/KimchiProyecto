@php($isEdit = isset($gallery) && $gallery)

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
    @csrf
    @isset($method)
        @method($method)
    @endisset
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <input type="text" name="category" class="form-control" value="{{ old('category', $gallery->category ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input type="file" name="image" class="form-control" @required(! $isEdit)>
            @if(! empty($gallery?->image))
                <small class="text-muted d-block mt-2">Imagen actual: {{ $gallery->image }}</small>
            @endif
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
