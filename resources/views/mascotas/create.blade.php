@extends('layouts.app')
@section('title', 'Agregar mascota')
@section('content')<div class="page-heading"><div class="page-eyebrow">Nueva ficha</div><h1>Registrar mascota</h1><p>Guarda sus datos para agendar y consultar su historial.</p></div><div class="card shadow-sm"><div class="card-body p-4 p-md-5"><form method="POST" action="{{ route('mascotas.store') }}">@include('mascotas._form', ['submit' => 'Guardar mascota'])</form></div></div>@endsection
