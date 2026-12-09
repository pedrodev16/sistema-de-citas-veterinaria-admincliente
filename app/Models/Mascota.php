<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mascota extends Model
{
    protected $fillable = ['nombre', 'especie', 'raza', 'fecha_nacimiento', 'notas'];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function usuario(): BelongsTo { return $this->belongsTo(User::class); }
    public function citas(): HasMany { return $this->hasMany(Cita::class); }
}
