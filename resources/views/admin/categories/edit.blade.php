@extends('layouts.admin')

@section('page_title', 'Editar categoría')

@section('content')
    @php($action = route('admin.categories.update', $category))
    @php($method = 'PUT')
    @include('admin.categories._form')
@endsection
