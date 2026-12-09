<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    protected $fillable = ['fecha', 'hora', 'descripcion', 'nombre_m', 'especie', 'mascota_id', 'estado', 'recordatorio_enviado_at'];

    protected function casts(): array
    {
        return ['fecha' => 'date', 'recordatorio_enviado_at' => 'datetime'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }
}
