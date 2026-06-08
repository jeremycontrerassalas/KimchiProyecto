@php($isEdit = isset($user) && $user)

<form method="POST" action="{{ $action }}" class="card border-0 shadow-sm">
    @csrf
    @isset($method)
        @method($method)
    @endisset
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}>
                <small class="text-muted">{{ $isEdit ? 'Déjalo vacío para mantener la contraseña actual.' : 'Mínimo 8 caracteres.' }}</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" {{ $isEdit ? '' : 'required' }}>
            </div>
            @if($isEdit)
                <div class="col-md-4">
                    <label class="form-label">Rol</label>
                    <select name="role" class="form-select" required>
                        <option value="0" @selected((int) old('role', $user->role ?? 0) === 0)>Usuario</option>
                        <option value="1" @selected((int) old('role', $user->role ?? 0) === 1)>Administrador</option>
                    </select>
                </div>
            @else
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        El usuario se creará con rol <strong>Usuario</strong> por defecto.
                    </div>
                </div>
            @endif
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>