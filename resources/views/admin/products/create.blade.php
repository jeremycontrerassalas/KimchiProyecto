@extends('layouts.admin')

@section('page_title', 'Nuevo producto')

@section('content')
    @php($action = route('admin.products.store'))
    @include('admin.products._form')
@endsection
