<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->date('fecha');
            $table->time('hora');
            $table->text('descripcion');
            $table->string('nombre_m', 100);
            $table->string('especie', 100);
            $table->timestamps();
            $table->unique(['usuario_id', 'fecha', 'hora']);
        });
    }

    public function down(): void { Schema::dropIfExists('citas'); }
};
