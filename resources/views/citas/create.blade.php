@extends('layouts.app')
@section('title', 'Agendar cita')
@section('content')<div class="page-heading"><div class="page-eyebrow">Nueva consulta</div><h1>Agendar una cita</h1><p>Selecciona tu mascota y encuentra un horario disponible.</p></div><div class="card shadow-sm"><div class="card-body p-4 p-md-5"><form method="POST" action="{{ route('citas.store') }}">@include('citas._form', ['submit' => 'Solicitar cita'])</form></div></div>@endsection
