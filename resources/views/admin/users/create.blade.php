@extends('layouts.admin')

@section('page_title', 'Nuevo usuario')

@section('content')
    @php($action = route('admin.users.store'))
    @include('admin.users._form')
@endsection