@extends('layouts.admin')

@section('page_title', 'Nuevo testimonio')

@section('content')
    @php($action = route('admin.testimonials.store'))
    @include('admin.testimonials._form')
@endsection
