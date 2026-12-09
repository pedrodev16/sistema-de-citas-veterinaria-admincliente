@extends('layouts.app')
@section('title', 'Historial de mascota')
@section('content')
<div class="page-heading"><div class="page-eyebrow">Ficha de salud</div><div class="d-flex gap-3 align-items-center"><span class="pet-avatar">🐾</span><div><h1 class="mb-1">Historial de {{ $mascota->nombre }}</h1><p class="mb-0">{{ $mascota->especie }} · {{ $mascota->raza ?: 'Raza no especificada' }}</p></div></div></div>
@forelse($citas as $cita)<article class="card appointment-card mb-3 shadow-sm"><div class="d-flex flex-wrap justify-content-between align-items-start gap-3"><div><div class="appointment-date">{{ $cita->fecha->locale('es')->translatedFormat('l, j \\d\\e F Y') }} · {{ substr($cita->hora, 0, 5) }}</div><p class="mb-0 mt-2">{{ $cita->descripcion }}</p></div><span class="status-badge status-{{ $cita->estado }}">{{ ucfirst($cita->estado) }}</span></div></article>@empty<div class="card p-4 text-center shadow-sm"><p class="text-secondary mb-0">Esta mascota aún no tiene citas registradas.</p></div>@endforelse
<div class="mt-3">{{ $citas->links() }}</div><a class="btn btn-outline-success" href="{{ route('mascotas.index') }}">← Volver a mascotas</a>
@endsection
