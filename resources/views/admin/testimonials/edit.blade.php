@extends('layouts.admin')

@section('page_title', 'Editar testimonio')

@section('content')
    @php($action = route('admin.testimonials.update', $testimonial))
    @php($method = 'PUT')
    @include('admin.testimonials._form')
@endsection
