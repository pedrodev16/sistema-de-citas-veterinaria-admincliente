@extends('layouts.app')
@section('title', 'Ingresar')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width:520px"><div class="card-body p-4 p-md-5">
<div class="text-center mb-4"><span class="pet-avatar mx-auto mb-3">🐾</span><div class="page-eyebrow">Nos alegra verte</div><h1 class="h3 fw-bold">Ingresar a VetCare</h1><p class="text-secondary mb-0">Continúa cuidando de tus mascotas.</p></div><form method="POST" action="{{ route('login.store') }}">@csrf
<div class="mb-3"><label class="form-label">Correo</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Contraseña</label><input class="form-control" type="password" name="password" required></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Recordarme</label></div>
<button class="btn btn-success">Ingresar</button> <a href="{{ route('register') }}">Crear cuenta</a></form>
</div></div>@endsection
