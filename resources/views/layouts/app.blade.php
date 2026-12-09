<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#185a46">
    <title>@yield('title', 'Citas Veterinarias') · VetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/vetcare.css') }}" rel="stylesheet">
</head>
<body class="vetcare">
<nav class="navbar navbar-expand-md vetcare-navbar sticky-top"><div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('citas.index') }}"><span class="brand-paw">🐾</span>VetCare</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#vetcareNav" aria-controls="vetcareNav" aria-expanded="false" aria-label="Abrir navegación"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="vetcareNav">
        @auth
            <div class="navbar-nav ms-md-4 me-auto gap-md-1">
                <a class="nav-link {{ request()->routeIs('citas.*') ? 'active' : '' }}" href="{{ route('citas.index') }}">Citas</a>
                <a class="nav-link {{ request()->routeIs('mascotas.*') ? 'active' : '' }}" href="{{ route('mascotas.index') }}">Mascotas</a>
                @if(auth()->user()->esPersonal())<a class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}" href="{{ route('agenda.week') }}">Agenda</a>@endif
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="user-chip"><span class="user-chip-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-success btn-sm">Cerrar sesión</button></form>
            </div>
        @else
            <div class="ms-auto d-flex align-items-center gap-3"><a class="nav-link" href="{{ route('login') }}">Ingresar</a><a class="btn btn-success btn-sm" href="{{ route('register') }}">Crear cuenta</a></div>
        @endauth
    </div>
</div></nav>
<main class="container vetcare-main">
    @if(session('status'))<div class="alert alert-success shadow-sm">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger shadow-sm"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
