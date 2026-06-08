@extends('layouts.admin')

@section('page_title', 'Editar imagen')

@section('content')
    @php($action = route('admin.gallery.update', $gallery))
    @php($method = 'PUT')
    @include('admin.gallery._form')
@endsection
