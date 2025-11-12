<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctores = [
            [
                'nombre' => 'Dr. Juan Pérez',
                'especialidad' => 'Cardiología',
                'telefono' => '3001234567',
                'correo' => 'juan.perez@consultorio.com',
                'horario_inicio' => '08:00',
                'horario_fin' => '14:00',
            ],
            [
                'nombre' => 'Dra. María López',
                'especialidad' => 'Pediatría',
                'telefono' => '3019876543',
                'correo' => 'maria.lopez@consultorio.com',
                'horario_inicio' => '10:00',
                'horario_fin' => '16:00',
            ],
            [
                'nombre' => 'Dr. Carlos Gómez',
                'especialidad' => 'Dermatología',
                'telefono' => '3025554321',
                'correo' => 'carlos.gomez@consultorio.com',
                'horario_inicio' => '09:00',
                'horario_fin' => '15:00',
            ],
        ];

        foreach ($doctores as $doctor) {
            Doctor::create($doctor);
        }
    }
}
