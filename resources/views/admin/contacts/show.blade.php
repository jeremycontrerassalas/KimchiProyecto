@extends('layouts.admin')

@section('page_title', 'Detalle del mensaje')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9">{{ $contact->name }}</dd>
            <dt class="col-sm-3">Correo</dt>
            <dd class="col-sm-9">{{ $contact->email }}</dd>
            <dt class="col-sm-3">Teléfono</dt>
            <dd class="col-sm-9">{{ $contact->phone }}</dd>
            <dt class="col-sm-3">Mensaje</dt>
            <dd class="col-sm-9">{{ $contact->message }}</dd>
        </dl>
    </div>
</div>
@endsection
