@if (session('welcome'))
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-soft border-0" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i>
            {{ session('welcome') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if (session('success'))
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="container pt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Revisa el formulario:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif
