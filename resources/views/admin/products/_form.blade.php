@php($isEdit = isset($product) && $product)

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
    @csrf
    @isset($method)
        @method($method)
    @endisset
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Categoría</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach($categories as $categoryItem)
                        <option value="{{ $categoryItem->id }}" @selected(old('category_id', $product->category_id ?? '') == $categoryItem->id)>{{ $categoryItem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="description" rows="4" class="form-control" required>{{ old('description', $product->description ?? '') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Ingredientes</label>
                <textarea name="ingredients" rows="3" class="form-control">{{ old('ingredients', $product->ingredients ?? '') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Imagen principal</label>
                <div class="admin-dropzone">
                    <div class="dropzone-content">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <div>
                            <strong>Arrastra o selecciona una imagen</strong>
                            <p class="text-muted">JPG, PNG, WEBP hasta 5MB.</p>
                        </div>
                    </div>
                    <input type="file" name="image" class="form-control dropzone-input" accept="image/jpeg,image/png,image/webp">
                </div>
                @if(! empty($product?->image))
                    <div class="dropzone-preview mt-3">
                        <img src="{{ asset($product->image) }}" alt="Preview" class="img-fluid rounded-3">
                        <p class="text-muted small mt-2">Imagen actual cargada.</p>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch mt-4">
                    <input type="hidden" name="featured" value="0">
                    <input class="form-check-input" type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured ?? false))>
                    <label class="form-check-label">Producto destacado</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch mt-4">
                    <input type="hidden" name="status" value="0">
                    <input class="form-check-input" type="checkbox" name="status" value="1" @checked(old('status', $product->status ?? true))>
                    <label class="form-check-label">Estado activo</label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
