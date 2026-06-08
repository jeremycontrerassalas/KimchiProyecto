@extends('layouts.app')

@section('meta_title', $product->name . ' | ' . config('kimchi.company_name'))
@section('meta_description', $product->description)

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <img src="{{ $product->image ? asset($product->image) : asset('assets/images/product-placeholder.svg') }}" class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $product->name }}">
            </div>
            <div class="col-lg-6">
                <span class="badge text-bg-warning mb-3">{{ $product->category?->name }}</span>
                <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
                <p class="lead text-secondary">{{ $product->description }}</p>
                <div class="detail-price mb-4">{{ currency_format($product->price) }}</div>
                @if($product->ingredients)
                    <div class="detail-box mb-4">
                        <h5>Ingredientes</h5>
                        <p class="mb-0">{{ $product->ingredients }}</p>
                    </div>
                @endif
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="{{ whatsapp_link('Hola, quiero pedir: ' . $product->name) }}" target="_blank" class="btn btn-warning btn-lg fw-semibold">
                        <i class="fa-brands fa-whatsapp me-2"></i>Pedir por WhatsApp
                    </a>
                    <a href="{{ route('menu') }}" class="btn btn-outline-primary btn-lg fw-semibold">Volver al menú</a>
                </div>
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <div class="mt-5">
                <x-section-title title="Productos relacionados" subtitle="Sugerencias para aumentar el pedido." align="start" />
                <div class="row g-4">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-md-6 col-lg-3">
                            <x-product-card :product="$relatedProduct" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
