<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paciente;

class PacienteSeeder extends Seeder
{
    public function run(): void
    {
        $pacientes = [
            [
                'nombre' => 'Pedro Ramírez',
                'documento' => '123456789',
                'telefono' => '3004567890',
                'correo' => 'pedro.ramirez@example.com',
                'direccion' => 'Calle 10 #5-20',
                'foto' => null,
                'historial_medico' => 'Hipertensión controlada con medicación.',
            ],
            [
                'nombre' => 'Laura Torres',
                'documento' => '987654321',
                'telefono' => '3012345678',
                'correo' => 'laura.torres@example.com',
                'direccion' => 'Av. Libertadores #12-30',
                'foto' => null,
                'historial_medico' => 'Alergia al polen y antecedentes de asma leve.',
            ],
            [
                'nombre' => 'Andrés Castillo',
                'documento' => '1122334455',
                'telefono' => '3028765432',
                'correo' => 'andres.castillo@example.com',
                'direccion' => 'Cra 8 #45-10',
                'foto' => null,
                'historial_medico' => 'Cirugía de rodilla en 2021, recuperación completa.',
            ],
        ];

        foreach ($pacientes as $paciente) {
            Paciente::create($paciente);
        }
    }
}
