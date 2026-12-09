<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function week(Request $request): View
    {
        $filters = $request->validate(['fecha' => ['nullable', 'date']]);
        $date = Carbon::parse($filters['fecha'] ?? today()->toDateString())->startOfWeek();
        $dates = collect(range(0, 6))->map(fn ($offset) => $date->copy()->addDays($offset));
        $citas = Cita::with(['mascota', 'usuario'])
            ->whereBetween('fecha', [$dates->first()->toDateString(), $dates->last()->toDateString()])
            ->orderBy('fecha')->orderBy('hora')->get()->groupBy(fn ($cita) => $cita->fecha->toDateString());
        return view('agenda.week', compact('dates', 'citas', 'date'));
    }
}
