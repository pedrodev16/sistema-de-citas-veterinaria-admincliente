<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AsignarRolPersonal extends Command
{
    protected $signature = 'usuarios:asignar-rol {email} {rol : cliente, veterinario o admin}';
    protected $description = 'Asigna un rol de acceso a una cuenta existente';

    public function handle(): int
    {
        $role = $this->argument('rol');
        if (! in_array($role, ['cliente', 'veterinario', 'admin'], true)) {
            $this->error('Rol no válido. Usa cliente, veterinario o admin.');
            return self::FAILURE;
        }
        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('No existe una cuenta con ese correo.');
            return self::FAILURE;
        }
        $user->update(['role' => $role]);
        $this->info("Rol {$role} asignado a {$user->email}.");
        return self::SUCCESS;
    }
}
