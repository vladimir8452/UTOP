<?php

namespace Database\Factories;

use App\Models\Comision;
use App\Models\Funcionario;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComisionFactory extends Factory
{
    protected $model = Comision::class;

    public function definition(): array
    {
        $inicio = $this->faker->dateTimeBetween('-2 months', 'now');
        $fin    = (clone $inicio)->modify('+' . $this->faker->numberBetween(1, 30) . ' days');

        return [
            'descripcion'     => $this->faker->sentence(),
            'fecha_inicio'    => $inicio->format('Y-m-d'),
            'fecha_fin'       => $fin->format('Y-m-d'),
            'funcionario_id'  => Funcionario::factory(),
            'activo'          => $this->faker->boolean(80), // 80 % prob. de estar activo
        ];
    }
}