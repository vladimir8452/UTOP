<?php

namespace Database\Seeders;

use App\Models\BajaMedica;
use App\Models\Funcionario;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BajaMedicaSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 50 bajas médicas con funcionarios existentes
        $funcionarios = Funcionario::all();

        if ($funcionarios->isEmpty()) {
            // Si no hay funcionarios, crear bajas médicas con funcionarios nuevos
            BajaMedica::factory()->count(50)->create();
        } else {
            // Crear bajas médicas para funcionarios existentes
            BajaMedica::factory()->count(50)->create([
                'funcionario_id' => function () use ($funcionarios) {
                    return $funcionarios->random()->id;
                }
            ]);
        }

        // Crear algunas bajas médicas específicas para testing
        BajaMedica::factory()->activa()->count(10)->create();
        BajaMedica::factory()->inactiva()->count(5)->create();
        BajaMedica::factory()->deTipo('enfermedad común')->count(8)->create();
        BajaMedica::factory()->deTipo('maternidad')->count(3)->create();

        $this->command->info('50 bajas médicas creadas exitosamente!');
        $this->command->info('- 10 bajas activas adicionales');
        $this->command->info('- 5 bajas inactivas adicionales');
        $this->command->info('- 8 bajas por enfermedad común');
        $this->command->info('- 3 bajas por maternidad');
    }
}