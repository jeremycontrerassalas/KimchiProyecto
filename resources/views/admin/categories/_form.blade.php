@php($isEdit = isset($category) && $category)

<form method="POST" action="{{ $action }}" class="card border-0 shadow-sm">
    @csrf
    @isset($method)
        @method($method)
    @endisset
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $category->description ?? '') }}</textarea>
        </div>
        <div class="form-check form-switch mb-4">
            <input type="hidden" name="status" value="0">
            <input class="form-check-input" type="checkbox" name="status" value="1" @checked(old('status', $category->status ?? true))>
            <label class="form-check-label">Estado activo</label>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
