<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClinicStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->esPersonal(), 403, 'Acceso reservado al personal de la clínica.');
        return $next($request);
    }
}
