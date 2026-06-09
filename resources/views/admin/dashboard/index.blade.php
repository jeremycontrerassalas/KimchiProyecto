@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
<div class="dashboard-overview mb-4">
    <div class="dashboard-hero card admin-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h2 class="mb-2">Hola, {{ auth()->user()->name ?? 'Administrador' }}.</h2>
                <p class="text-muted mb-0">Este es el estado actual de tu tienda. Revisa los indicadores clave y la actividad más reciente.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="topbar-chip topbar-chip-filled">
                    <i class="fa-solid fa-chart-line"></i>
                    Actualizado ahora
                </div>
                <div class="topbar-chip">
                    <i class="fa-solid fa-calendar-day"></i>
                    {{ now()->translatedFormat('d \d\e F') }}
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-blue"><i class="fa-solid fa-bowl-food"></i></span>
                    <span class="text-muted">Productos</span>
                </div>
                <h3>{{ $totalProducts }}</h3>
                <p>Items activos</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-orange"><i class="fa-solid fa-tags"></i></span>
                    <span class="text-muted">Categorías</span>
                </div>
                <h3>{{ $totalCategories }}</h3>
                <p>Categorías disponibles</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-teal"><i class="fa-solid fa-users"></i></span>
                    <span class="text-muted">Usuarios</span>
                </div>
                <h3>{{ $totalUsers }}</h3>
                <p>Registros recientes</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-violet"><i class="fa-solid fa-image"></i></span>
                    <span class="text-muted">Galería</span>
                </div>
                <h3>{{ $latestGallery->count() }}</h3>
                <p>Imágenes recientes</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-slate"><i class="fa-solid fa-envelope"></i></span>
                    <span class="text-muted">Mensajes</span>
                </div>
                <h3>{{ $totalContacts }}</h3>
                <p>Consultas recibidas</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-amber"><i class="fa-solid fa-quote-left"></i></span>
                    <span class="text-muted">Testimonios</span>
                </div>
                <h3>{{ $totalTestimonials }}</h3>
                <p>Reseñas activas</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h3 class="mb-1">Últimos productos agregados</h3>
                    <p class="text-muted mb-0">Revisa los productos añadidos recientemente.</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
            </div>
            <div class="admin-card-body admin-table">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? '—' }}</td>
                                    <td>${{ number_format($product->price, 2, ',', '.') }}</td>
                                    <td>{{ $product->status ? 'Activo' : 'Inactivo' }}</td>
                                    <td>{{ $product->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">No hay productos recientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <div>
                    <h3 class="mb-1">Actividad reciente</h3>
                    <p class="text-muted mb-0">Resumen rápido de usuarios, imágenes y mensajes.</p>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <h5 class="mb-3">Últimos usuarios</h5>
                        <div class="list-group admin-list-group">
                            @forelse($latestUsers as $user)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                    <div class="badge bg-secondary bg-opacity-10 text-secondary">{{ $user->role === 1 ? 'Admin' : 'Usuario' }}</div>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">No hay usuarios nuevos.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-3">Últimas imágenes</h5>
                        <div class="list-group admin-list-group">
                            @forelse($latestGallery as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                    <div>
                                        <strong>{{ $item->title }}</strong>
                                        <div class="text-muted small">{{ $item->category }}</div>
                                    </div>
                                    <span class="text-muted small">{{ $item->created_at->format('d/m') }}</span>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">No hay imágenes recientes.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-3">Mensajes recientes</h5>
                        <div class="list-group admin-list-group">
                            @forelse($latestContacts as $contact)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                    <div>
                                        <strong>{{ $contact->name }}</strong>
                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($contact->message, 40) }}</div>
                                    </div>
                                    <span class="text-muted small">{{ $contact->created_at->format('d/m') }}</span>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">No hay mensajes recientes.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
