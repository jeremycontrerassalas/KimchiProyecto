@php($isEdit = isset($testimonial) && $testimonial)

<form method="POST" action="{{ $action }}" class="card border-0 shadow-sm">
    @csrf
    @isset($method)
        @method($method)
    @endisset
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Nombre del cliente</label>
            <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $testimonial->client_name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Comentario</label>
            <textarea name="comment" rows="4" class="form-control" required>{{ old('comment', $testimonial->comment ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Calificación</label>
            <input type="number" name="rating" min="1" max="5" class="form-control" value="{{ old('rating', $testimonial->rating ?? 5) }}" required>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
