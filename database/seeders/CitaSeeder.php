<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cita;

class CitaSeeder extends Seeder
{
    public function run(): void
    {
        $citas = [
            [
                'paciente_id' => 1,
                'doctor_id' => 1,
                'fecha' => '2025-11-13',
                'hora' => '09:00',
                'estado' => 'Programada',
                'diagnostico' => 'Chequeo rutinario de presión arterial.',
                'receta' => 'Continuar con medicación diaria.',
            ],
            [
                'paciente_id' => 2,
                'doctor_id' => 2,
                'fecha' => '2025-11-14',
                'hora' => '10:30',
                'estado' => 'Programada',
                'diagnostico' => 'Control pediátrico trimestral.',
                'receta' => 'Jarabe infantil 10ml cada 8 horas.',
            ],
            [
                'paciente_id' => 3,
                'doctor_id' => 3,
                'fecha' => '2025-11-15',
                'hora' => '13:00',
                'estado' => 'Pendiente',
                'diagnostico' => 'Evaluación dermatológica por erupciones.',
                'receta' => 'Crema tópica 2 veces al día.',
            ],
        ];

        foreach ($citas as $cita) {
            Cita::create($cita);
        }
    }
}
