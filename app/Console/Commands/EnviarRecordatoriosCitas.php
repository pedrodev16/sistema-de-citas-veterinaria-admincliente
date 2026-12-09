<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioCita;
use App\Models\Cita;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class EnviarRecordatoriosCitas extends Command
{
    protected $signature = 'citas:recordatorios';
    protected $description = 'Envía recordatorios por correo para citas confirmadas del día siguiente';

    public function handle(): int
    {
        $from = now()->addHours(23)->startOfMinute();
        $to = now()->addHours(25)->endOfMinute();
        $sent = 0;
        Cita::with(['usuario', 'mascota'])
            ->where('estado', 'confirmada')->whereNull('recordatorio_enviado_at')
            ->whereBetween('fecha', [$from->toDateString(), $to->toDateString()])
            ->orderBy('fecha')->orderBy('hora')->chunkById(100, function ($citas) use ($from, $to, &$sent) {
                foreach ($citas as $cita) {
                    $startsAt = Carbon::parse($cita->fecha->toDateString().' '.$cita->hora);
                    if (! $startsAt->betweenIncluded($from, $to)) continue;
                    Mail::to($cita->usuario->email)->send(new RecordatorioCita($cita));
                    $cita->update(['recordatorio_enviado_at' => now()]);
                    $sent++;
                }
            });
        $this->info("Recordatorios enviados: {$sent}");
        return self::SUCCESS;
    }
}
