@extends('layouts.app')
@section('title', 'Editar cita')
@section('content')<div class="page-heading"><div class="page-eyebrow">Actualizar reserva</div><h1>Editar cita</h1><p>Modifica la fecha, hora o motivo de la consulta.</p></div><div class="card shadow-sm"><div class="card-body p-4 p-md-5"><form method="POST" action="{{ route('citas.update', $cita) }}">@method('PUT') @include('citas._form', ['submit' => 'Guardar cambios'])</form></div></div>@endsection
