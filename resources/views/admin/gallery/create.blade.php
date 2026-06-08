@extends('layouts.admin')

@section('page_title', 'Nueva imagen')

@section('content')
    @php($action = route('admin.gallery.store'))
    @include('admin.gallery._form')
@endsection
