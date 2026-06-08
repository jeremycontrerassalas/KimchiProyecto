@extends('layouts.admin')

@section('page_title', 'Editar producto')

@section('content')
    @php($action = route('admin.products.update', $product))
    @php($method = 'PUT')
    @include('admin.products._form')
@endsection
