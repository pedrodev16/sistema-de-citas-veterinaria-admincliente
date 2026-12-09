<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Mascota;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Cita::with(['mascota', 'usuario']);
        if (! $request->user()->esPersonal()) {
            $query->where('usuario_id', $request->user()->id);
        }
        $upcoming = (clone $query)->whereDate('fecha', '>=', today())->whereIn('estado', ['pendiente', 'confirmada']);
        $stats = [
            'upcoming' => (clone $upcoming)->count(),
            'pending' => (clone $query)->where('estado', 'pendiente')->count(),
            'today' => (clone $query)->whereDate('fecha', today())->whereIn('estado', ['pendiente', 'confirmada'])->count(),
            'pets' => $request->user()->esPersonal() ? null : $request->user()->mascotas()->count(),
        ];
        $nextCita = (clone $upcoming)->orderBy('fecha')->orderBy('hora')->first();
        $citas = $query
            ->when($request->filled('buscar'), fn ($q) => $q->where(fn ($sub) => $sub
                ->where('nombre_m', 'like', '%'.$request->buscar.'%')
                ->orWhere('especie', 'like', '%'.$request->buscar.'%')
                ->orWhere('descripcion', 'like', '%'.$request->buscar.'%')
                ->orWhereHas('mascota', fn ($pet) => $pet->where('nombre', 'like', '%'.$request->buscar.'%'))
                ->orWhereHas('usuario', fn ($user) => $user->where('name', 'like', '%'.$request->buscar.'%'))))
            ->when($request->filled('fecha'), fn ($q) => $q->whereDate('fecha', $request->fecha))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->orderBy('fecha')->orderBy('hora')->paginate(10)->withQueryString();
        return view('citas.index', compact('citas', 'stats', 'nextCita'));
    }

    public function create(Request $request): View
    {
        $mascotas = $request->user()->mascotas()->orderBy('nombre')->get();
        return view('citas.create', compact('mascotas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $mascota = $request->user()->mascotas()->findOrFail($data['mascota_id']);
        $request->user()->citas()->create($data + [
            'nombre_m' => $mascota->nombre,
            'especie' => $mascota->especie,
            'estado' => 'pendiente',
        ]);
        return redirect()->route('citas.index')->with('status', 'Cita solicitada. El personal de la clínica la confirmará.');
    }

    public function edit(Cita $cita, Request $request): View
    {
        abort_unless($cita->usuario_id === $request->user()->id, 403);
        abort_if($cita->estado === 'cancelada' || $cita->estado === 'atendida', 403);
        $mascotas = $request->user()->mascotas()->orderBy('nombre')->get();
        return view('citas.edit', compact('cita', 'mascotas'));
    }

    public function update(Request $request, Cita $cita): RedirectResponse
    {
        abort_unless($cita->usuario_id === $request->user()->id, 403);
        abort_if($cita->estado === 'cancelada' || $cita->estado === 'atendida', 403);
        $data = $this->validated($request, $cita);
        $mascota = $request->user()->mascotas()->findOrFail($data['mascota_id']);
        $cita->update($data + ['nombre_m' => $mascota->nombre, 'especie' => $mascota->especie, 'recordatorio_enviado_at' => null]);
        return redirect()->route('citas.index')->with('status', 'Cita actualizada correctamente.');
    }

    public function destroy(Cita $cita, Request $request): RedirectResponse
    {
        $this->authorizeOwner($cita, $request);
        abort_if($cita->estado === 'atendida', 403);
        $cita->update(['estado' => 'cancelada']);
        return redirect()->route('citas.index')->with('status', 'Cita cancelada.');
    }

    public function availability(Request $request): JsonResponse
    {
        $data = $request->validate(['fecha' => ['required', 'date', 'after_or_equal:today']]);
        $date = Carbon::parse($data['fecha']);
        $days = config('schedule.days');
        if (! in_array($date->dayOfWeekIso, $days, true)) {
            return response()->json(['slots' => []]);
        }

        $interval = config('schedule.slot_minutes');
        $start = Carbon::parse($date->toDateString().' '.config('schedule.opens'));
        $end = Carbon::parse($date->toDateString().' '.config('schedule.closes'));
        $reserved = Cita::whereDate('fecha', $date)->where('estado', '!=', 'cancelada')->pluck('hora')->map(fn ($h) => substr($h, 0, 5))->all();
        $slots = [];
        for ($slot = $start->copy(); $slot->copy()->addMinutes($interval)->lte($end); $slot->addMinutes($interval)) {
            $time = $slot->format('H:i');
            if (! in_array($time, $reserved, true)) $slots[] = $time;
        }
        return response()->json(['slots' => $slots]);
    }

    public function status(Request $request, Cita $cita): RedirectResponse
    {
        $allowed = match ($cita->estado) {
            'pendiente' => ['confirmada', 'cancelada'],
            'confirmada' => ['atendida', 'cancelada'],
            default => [],
        };
        abort_if($allowed === [], 422, 'Esta cita ya está cerrada.');
        $data = $request->validate(['estado' => ['required', Rule::in($allowed)]]);
        $cita->update(['estado' => $data['estado']]);
        return back()->with('status', 'Estado de la cita actualizado.');
    }

    private function validated(Request $request, ?Cita $cita = null): array
    {
        $data = $request->validate([
            'mascota_id' => ['required', 'integer', Rule::exists('mascotas', 'id')->where('user_id', $request->user()->id)],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'descripcion' => ['required', 'string', 'max:2000'],
        ]);

        $date = Carbon::parse($data['fecha']);
        $opens = Carbon::parse($data['fecha'].' '.config('schedule.opens'));
        $closes = Carbon::parse($data['fecha'].' '.config('schedule.closes'));
        $time = Carbon::parse($data['fecha'].' '.$data['hora']);
        $interval = (int) config('schedule.slot_minutes');
        if (! (in_array($date->dayOfWeekIso, config('schedule.days'), true)
            && $time->gte($opens) && $time->copy()->addMinutes($interval)->lte($closes)
            && ((int) $opens->diffInMinutes($time)) % $interval === 0)) {
            throw ValidationException::withMessages(['hora' => 'La hora elegida está fuera del horario de atención.']);
        }

        $reserved = Cita::whereDate('fecha', $date)->where('hora', $time->format('H:i:s'))
            ->where('estado', '!=', 'cancelada')->when($cita, fn ($q) => $q->where('id', '<>', $cita->id))->exists();
        if ($reserved) throw ValidationException::withMessages(['hora' => 'Ese horario ya está reservado. Elige otro disponible.']);

        return $data;
    }

    private function authorizeOwner(Cita $cita, Request $request): void
    {
        abort_unless($request->user()->esPersonal() || $cita->usuario_id === $request->user()->id, 403);
    }
}
