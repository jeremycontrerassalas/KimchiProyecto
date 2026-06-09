@extends('layouts.admin')

@section('page_title', 'Crear usuario')

@section('content')
    @php($action = route('admin.users.store'))
    @include('admin.users._form')
@endsection
