@csrf
<div class="mb-3"><label class="form-label">Mascota</label><select class="form-select" name="mascota_id" required><option value="">Selecciona una mascota</option>@foreach($mascotas as $mascota)<option value="{{ $mascota->id }}" @selected(old('mascota_id', $cita->mascota_id ?? '') == $mascota->id)>{{ $mascota->nombre }} · {{ $mascota->especie }}</option>@endforeach</select>@if($mascotas->isEmpty())<div class="form-text">Primero <a href="{{ route('mascotas.create') }}">registra una mascota</a>.</div>@endif</div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Fecha</label><input class="form-control" id="fecha-cita" type="date" name="fecha" min="{{ now()->toDateString() }}" value="{{ old('fecha', isset($cita) ? $cita->fecha->format('Y-m-d') : '') }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Hora disponible</label><select class="form-select" id="hora-cita" name="hora" data-current="{{ old('hora', isset($cita) ? substr($cita->hora, 0, 5) : '') }}" required><option value="">Selecciona primero la fecha</option></select><div class="form-text" id="ayuda-hora">Horario: {{ config('schedule.opens') }} a {{ config('schedule.closes') }}, lunes a sábado.</div></div></div>
<div class="mb-3"><label class="form-label">Motivo de consulta</label><textarea class="form-control" name="descripcion" rows="3" maxlength="2000" required>{{ old('descripcion', $cita->descripcion ?? '') }}</textarea></div>
<button class="btn btn-success" @disabled($mascotas->isEmpty())>{{ $submit }}</button> <a class="btn btn-outline-secondary" href="{{ route('citas.index') }}">Cancelar</a>
<script>
const dateInput = document.getElementById('fecha-cita');
const timeSelect = document.getElementById('hora-cita');
const help = document.getElementById('ayuda-hora');
async function loadSlots() {
    timeSelect.innerHTML = '<option value="">Cargando horarios…</option>';
    if (!dateInput.value) { timeSelect.innerHTML = '<option value="">Selecciona primero la fecha</option>'; return; }
    try {
        const response = await fetch(`{{ route('citas.availability') }}?fecha=${encodeURIComponent(dateInput.value)}`, {headers: {'Accept':'application/json'}});
        const data = await response.json();
        const current = timeSelect.dataset.current;
        const slots = data.slots || [];
        if (current && !slots.includes(current)) slots.unshift(current);
        timeSelect.innerHTML = slots.length ? '<option value="">Selecciona una hora</option>' : '<option value="">No hay horarios disponibles</option>';
        slots.forEach(slot => { const option = document.createElement('option'); option.value = slot; option.textContent = slot + (slot === current && !data.slots.includes(current) ? ' (horario actual)' : ''); option.selected = slot === current; timeSelect.append(option); });
        help.textContent = data.slots.length ? 'Los horarios ya reservados no aparecen.' : 'No quedan horarios para esta fecha.';
    } catch { timeSelect.innerHTML = '<option value="">No se pudieron cargar los horarios</option>'; }
}
dateInput.addEventListener('change', () => { timeSelect.dataset.current = ''; loadSlots(); });
loadSlots();
</script>
