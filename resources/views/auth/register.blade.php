@extends('layouts.app')
@section('title', 'Crear cuenta')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width:560px"><div class="card-body p-4 p-md-5">
<div class="text-center mb-4"><span class="pet-avatar mx-auto mb-3">🐾</span><div class="page-eyebrow">Una cuenta para cada patita</div><h1 class="h3 fw-bold">Únete a VetCare</h1><p class="text-secondary mb-0">Registra tus datos y empieza a organizar sus cuidados.</p></div><form method="POST" action="{{ route('register.store') }}">@csrf
<div class="mb-3"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="{{ old('nombre') }}" required maxlength="100"></div>
<div class="mb-3"><label class="form-label">Correo</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Teléfono de contacto</label><input class="form-control" type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" required></div>
<div class="mb-3"><label class="form-label">Contraseña (mínimo 8 caracteres, letras y números)</label><input class="form-control" type="password" name="password" required></div>
<div class="mb-3"><label class="form-label">Confirmar contraseña</label><input class="form-control" type="password" name="password_confirmation" required></div>
<button class="btn btn-success">Registrarme</button> <a href="{{ route('login') }}">Ya tengo cuenta</a></form>
</div></div>@endsection
