<?php

namespace Database\Factories;

use App\Models\Permiso;
use App\Models\Funcionario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermisoFactory extends Factory
{
    protected $model = Permiso::class;

    public function definition(): array
    {
        $inicio = $this->faker->dateTimeBetween('-3 months', 'now');
        $fin    = (clone $inicio)->modify('+' . $this->faker->numberBetween(1, 15) . ' days');

        return [
            'tipo_permiso'   => $this->faker->randomElement(['Anual', 'Enfermedad', 'Personal', 'Calamidad', 'Estudio']),
            'fecha_inicio'   => $inicio->format('Y-m-d'),
            'fecha_fin'      => $fin->format('Y-m-d'),
            'descripcion'    => $this->faker->optional()->sentence(),
            'funcionario_id' => Funcionario::factory(),
            'aprobado'       => $this->faker->boolean(75), // 75 % de probabilidad de estar aprobado
            'activo'         => $this->faker->boolean(90), // 90 % de probabilidad de estar activo
        ];
    }
}