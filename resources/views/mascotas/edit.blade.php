@extends('layouts.app')
@section('title', 'Editar mascota')
@section('content')<div class="page-heading"><div class="page-eyebrow">Ficha de mascota</div><h1>Editar {{ $mascota->nombre }}</h1><p>Mantén sus datos y notas al día.</p></div><div class="card shadow-sm"><div class="card-body p-4 p-md-5"><form method="POST" action="{{ route('mascotas.update', $mascota) }}">@method('PUT') @include('mascotas._form', ['submit' => 'Guardar cambios'])</form></div></div>@endsection
