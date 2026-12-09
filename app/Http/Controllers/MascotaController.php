<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MascotaController extends Controller
{
    public function index(Request $request): View
    {
        $mascotas = $request->user()->mascotas()->withCount('citas')->orderBy('nombre')->get();
        return view('mascotas.index', compact('mascotas'));
    }
    public function create(): View { return view('mascotas.create'); }
    public function store(Request $request): RedirectResponse
    {
        $request->user()->mascotas()->create($this->validated($request));
        return redirect()->route('mascotas.index')->with('status', 'Mascota registrada.');
    }
    public function edit(Request $request, Mascota $mascota): View
    {
        $this->owner($request, $mascota);
        return view('mascotas.edit', compact('mascota'));
    }
    public function update(Request $request, Mascota $mascota): RedirectResponse
    {
        $this->owner($request, $mascota);
        $mascota->update($this->validated($request));
        $mascota->citas()->update(['nombre_m' => $mascota->nombre, 'especie' => $mascota->especie]);
        return redirect()->route('mascotas.index')->with('status', 'Datos de la mascota actualizados.');
    }
    public function destroy(Request $request, Mascota $mascota): RedirectResponse
    {
        $this->owner($request, $mascota);
        $mascota->delete();
        return redirect()->route('mascotas.index')->with('status', 'Mascota eliminada; el historial de citas permanece.');
    }
    public function history(Request $request, Mascota $mascota): View
    {
        $this->owner($request, $mascota);
        $citas = $mascota->citas()->orderByDesc('fecha')->orderByDesc('hora')->paginate(10);
        return view('mascotas.history', compact('mascota', 'citas'));
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', 'string', 'max:80'],
            'raza' => ['nullable', 'string', 'max:100'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ]);
    }
    private function owner(Request $request, Mascota $mascota): void
    {
        abort_unless($mascota->user_id === $request->user()->id, 403);
    }
}
