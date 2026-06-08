@extends('layouts.app')

@section('meta_title', 'Nosotros | ' . config('kimchi.company_name'))
@section('meta_description', 'Conoce la historia, misión, visión y valores de Kimchi Foods.')

@section('content')
<section class="page-header py-5 text-white">
    <div class="container py-4">
        <h1 class="fw-bold mb-2">Nosotros</h1>
        <p class="mb-0">Historia, propósito y visión de Kimchi Foods.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <x-section-title title="Historia" align="start" />
                <p>Kimchi Foods nace con la idea de llevar la energía de la street food coreana a un formato moderno, rápido y memorable. La marca mezcla sabor auténtico, identidad visual joven y un flujo de pedido optimizado para convertir visitas en ventas.</p>
            </div>
            <div class="col-lg-6">
                <x-section-title title="Misión, visión y valores" align="start" />
                <div class="about-card mb-3"><h5>Misión</h5><p class="mb-0">Ofrecer comida coreana y street food de calidad con una experiencia ágil, atractiva y fácil de pedir.</p></div>
                <div class="about-card mb-3"><h5>Visión</h5><p class="mb-0">Ser una marca referente de comida coreana urbana con fuerte presencia digital y crecimiento sostenible.</p></div>
                <div class="about-card"><h5>Valores</h5><p class="mb-0">Calidad, cercanía, innovación, rapidez y autenticidad.</p></div>
            </div>
        </div>
    </div>
</section>
@endsection
