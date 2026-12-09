<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Make the migration restartable: MySQL may keep earlier ALTER TABLE
        // statements even when a later statement in this migration fails.
        if (! Schema::hasColumn('citas', 'mascota_id')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->foreignId('mascota_id')->nullable()->after('usuario_id');
            });
        }

        $petForeignKeyExists = collect(Schema::getForeignKeys('citas'))
            ->contains(fn (array $key) => in_array('mascota_id', $key['columns'] ?? [], true));
        if (! $petForeignKeyExists) {
            Schema::table('citas', function (Blueprint $table) {
                $table->foreign('mascota_id')->references('id')->on('mascotas')->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('citas', 'estado')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->string('estado', 20)->default('pendiente')->after('especie');
            });
        }
        if (! Schema::hasIndex('citas', 'citas_estado_index')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->index('estado');
            });
        }

        if (! Schema::hasColumn('citas', 'recordatorio_enviado_at')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->timestamp('recordatorio_enviado_at')->nullable()->after('estado');
            });
        }

        // The old composite unique index starts with usuario_id, so InnoDB
        // also uses it for the user foreign key. Replace it with a simple
        // usuario_id index before removing the uniqueness restriction.
        if (! Schema::hasIndex('citas', 'citas_usuario_id_index')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->index('usuario_id');
            });
        }
        if (Schema::hasIndex('citas', 'citas_usuario_id_fecha_hora_unique', 'unique')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropUnique('citas_usuario_id_fecha_hora_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('citas', 'citas_usuario_id_fecha_hora_unique', 'unique') === false) {
            Schema::table('citas', function (Blueprint $table) {
                $table->unique(['usuario_id', 'fecha', 'hora']);
            });
        }

        $petForeignKey = collect(Schema::getForeignKeys('citas'))
            ->first(fn (array $key) => in_array('mascota_id', $key['columns'] ?? [], true));
        if ($petForeignKey) {
            Schema::table('citas', function (Blueprint $table) use ($petForeignKey) {
                $table->dropForeign($petForeignKey['name']);
            });
        }

        foreach (['mascota_id', 'estado', 'recordatorio_enviado_at'] as $column) {
            if (Schema::hasColumn('citas', $column)) {
                Schema::table('citas', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        if (Schema::hasIndex('citas', 'citas_estado_index')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropIndex('citas_estado_index');
            });
        }
        if (Schema::hasIndex('citas', 'citas_usuario_id_index')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropIndex('citas_usuario_id_index');
            });
        }
    }
};
