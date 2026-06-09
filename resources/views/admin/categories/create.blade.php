@extends('layouts.admin')

@section('page_title', 'Nueva categoría')

@section('content')
    @php($action = route('admin.categories.store'))
    @include('admin.categories._form')
@endsection
