<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cargo;
use App\Models\Funcionario;

class FuncionarioCargoSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 5 cargos
        Cargo::factory()->count(5)->create()->each(function ($cargo) {
            // Para cada cargo, crear entre 3 y 7 funcionarios asignados
            Funcionario::factory()->count(rand(3, 7))->create()->each(function ($funcionario) use ($cargo) {
                $funcionario->cargos()->attach($cargo->id, [
                    'tipo_area' => fake()->randomElement(['Administrativa', 'Financiera', 'Legal', 'Técnica']),
                ]);
            });
        });
    }
}
