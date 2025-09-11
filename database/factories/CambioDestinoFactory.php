<?php

namespace Database\Factories;

use App\Models\CambioDestino;
use App\Models\Funcionario;
use Illuminate\Database\Eloquent\Factories\Factory;

class CambioDestinoFactory extends Factory
{
    protected $model = CambioDestino::class;

    public function definition(): array
    {
        return [
            'funcionario_id' => Funcionario::factory(),
            'unidad_destino' => $this->faker->word(),
            'fecha_destino' => $this->faker->date(),
            'destino_anterior' => $this->faker->word(),
            'activo' => $this->faker->boolean(),
        ];
    }
}