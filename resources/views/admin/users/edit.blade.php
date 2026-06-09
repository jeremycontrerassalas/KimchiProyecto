@extends('layouts.admin')

@section('page_title', 'Editar usuario')

@section('content')
    @php($action = route('admin.users.update', $user))
    @php($method = 'PUT')
    @include('admin.users._form')
@endsection
