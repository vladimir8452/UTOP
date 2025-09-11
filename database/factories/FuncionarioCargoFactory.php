<?php

namespace Database\Factories;

use App\Models\FuncionarioCargo;
use App\Models\Funcionario;
use App\Models\Cargo;
use Illuminate\Database\Eloquent\Factories\Factory;

class FuncionarioCargoFactory extends Factory
{
    protected $model = FuncionarioCargo::class;

    public function definition(): array
    {
        return [
            'funcionario_id' => Funcionario::factory(),
            'cargo_id' => Cargo::factory(),
            'tipo_area' => $this->faker->randomElement(['Administrativa', 'Operativa', 'Técnica', 'Logística']),
        ];
    }
}