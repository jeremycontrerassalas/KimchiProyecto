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
            <div class="admin-dropzone">
                <div class="dropzone-content">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <div>
                        <strong>Arrastra o selecciona una imagen</strong>
                        <p class="text-muted">JPG, PNG, WEBP hasta 5MB.</p>
                    </div>
                </div>
                <input type="file" name="image" class="form-control dropzone-input" accept="image/jpeg,image/png,image/webp" @required(! $isEdit)>
            </div>
            @if(! empty($gallery?->image))
                <div class="dropzone-preview mt-3">
                    <img src="{{ asset($gallery->image) }}" alt="Preview" class="img-fluid rounded-3">
                    <p class="text-muted small mt-2">Imagen actual cargada.</p>
                </div>
            @endif
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
