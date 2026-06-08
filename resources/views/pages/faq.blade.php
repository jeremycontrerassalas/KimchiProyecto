@extends('layouts.app')

@section('meta_title', 'Preguntas Frecuentes | ' . config('kimchi.company_name'))
@section('meta_description', 'Respuestas sobre horarios, pagos, preparación y cobertura en Kimchi Foods.')

@section('content')
<section class="page-header py-5 text-white">
    <div class="container py-4">
        <h1 class="fw-bold mb-2">Preguntas Frecuentes</h1>
        <p class="mb-0">Resolvemos las dudas más comunes antes del pedido.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="accordion shadow-sm" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">Horarios</button>
                </h2>
                <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">{{ site_setting('opening_hours', config('kimchi.opening_hours')) }}</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo">Métodos de pago</button>
                </h2>
                <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Aceptamos efectivo, transferencia y pago por billeteras digitales según disponibilidad.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree">Tiempo de preparación</button>
                </h2>
                <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">El tiempo de preparación depende del volumen de pedidos, pero buscamos despachar lo más rápido posible.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour">Cobertura</button>
                </h2>
                <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">La cobertura de delivery depende de la zona. Escríbenos por WhatsApp para confirmarla.</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
