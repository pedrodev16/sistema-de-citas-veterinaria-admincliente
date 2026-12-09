<h1>Hola, {{ $cita->usuario->name }}</h1>
<p>Te recordamos tu cita veterinaria confirmada para mañana:</p>
<ul>
    <li>Mascota: {{ $cita->mascota?->nombre ?? $cita->nombre_m }} ({{ $cita->mascota?->especie ?? $cita->especie }})</li>
    <li>Fecha: {{ $cita->fecha->format('d/m/Y') }}</li>
    <li>Hora: {{ substr($cita->hora, 0, 5) }}</li>
    <li>Motivo: {{ $cita->descripcion }}</li>
</ul>
<p>Si necesitas cambiar la cita, ingresa a tu cuenta o comunícate con la clínica.</p>
