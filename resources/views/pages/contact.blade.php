@extends('layouts.app')

@section('meta_title', 'Contacto | ' . config('kimchi.company_name'))
@section('meta_description', 'Formulario de contacto, horarios, dirección y redes sociales de Kimchi Foods.')

@section('content')
<section class="page-header py-5 text-white">
    <div class="container py-4">
        <h1 class="fw-bold mb-2">Contacto</h1>
        <p class="mb-0">Escríbenos y te respondemos lo antes posible.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="fw-bold mb-4">Formulario de contacto</h3>
                        <form method="POST" action="{{ route('contact.store') }}" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Correo</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Mensaje</label>
                                <textarea name="message" rows="5" class="form-control" required></textarea>
                            </div>
                            <div class="col-12 d-grid d-md-flex gap-3">
                                <button class="btn btn-primary btn-lg" type="submit">Enviar mensaje</button>
                                <a href="{{ whatsapp_link('Hola, quiero información de Kimchi Foods.') }}" target="_blank" class="btn btn-warning btn-lg fw-semibold">Escribir por WhatsApp</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="info-box mb-3">
                    <h5>WhatsApp</h5>
                    <p class="mb-0">{{ site_setting('whatsapp', config('kimchi.whatsapp')) }}</p>
                </div>
                <div class="info-box mb-3">
                    <h5>Dirección</h5>
                    <p class="mb-0">{{ site_setting('address', config('kimchi.address')) }}</p>
                </div>
                <div class="info-box mb-3">
                    <h5>Redes sociales</h5>
                    <div class="d-flex gap-3">
                        @if(site_setting('facebook'))<a href="{{ site_setting('facebook') }}" target="_blank"><i class="fa-brands fa-facebook fa-lg"></i></a>@endif
                        @if(site_setting('instagram'))<a href="{{ site_setting('instagram') }}" target="_blank"><i class="fa-brands fa-instagram fa-lg"></i></a>@endif
                    </div>
                </div>
                <div class="info-box">
                    <h5>Horarios</h5>
                    <p class="mb-0">{{ site_setting('opening_hours', config('kimchi.opening_hours')) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
