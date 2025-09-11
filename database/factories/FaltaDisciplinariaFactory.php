<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FaltaDisciplinaria>
 */
class FaltaDisciplinariaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'descripcion' => $this->faker->text(60),
            'fecha' => $this->faker->date(),
            'funcionario_id' => \App\Models\Funcionario::factory(), // Crea un funcionario relacionado
            'tipo_gravedad' => $this->faker->randomElement(['leve', 'grave', 'muy grave']),
        ];
    }
}