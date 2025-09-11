<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sancion>
 */
class SancionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fechaInicio = $this->faker->dateTimeBetween('-1 year', 'now');
        $fechaFin = $this->faker->dateTimeBetween($fechaInicio, '+6 months');
        $activa = $fechaFin > now();
        
        return [
            'tipo_sancion' => $this->faker->randomElement(['Amonestación verbal', 'Amonestación escrita', 'Suspensión', 'Despido']),
            'descripcion' => $this->faker->sentence(),
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'funcionario_id' => \App\Models\Funcionario::factory(), // Crea un funcionario relacionado
            'activa' => $activa,
        ];
    }
}