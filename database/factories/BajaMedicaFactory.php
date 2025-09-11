<?php

namespace Database\Factories;

use App\Models\BajaMedica;
use App\Models\Funcionario;
use Illuminate\Database\Eloquent\Factories\Factory;

class BajaMedicaFactory extends Factory
{
    protected $model = BajaMedica::class;

    public function definition(): array
    {
        $fechaInicio = $this->faker->dateTimeBetween('-1 year', 'now');
        $diasDuracion = $this->faker->numberBetween(1, 90);
        $fechaFin = (clone $fechaInicio)->modify("+{$diasDuracion} days");

        $tiposBaja = ['enfermedad común', 'accidente laboral', 'maternidad', 'paternidad', 'cuidado familiar'];

        return [
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'tipo_baja' => $this->faker->randomElement($tiposBaja),
            'funcionario_id' => Funcionario::factory(),
            'activo' => $this->faker->boolean(80), // 80% de probabilidad de estar activo
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function activa(): static
    {
        return $this->state(fn (array $attributes) => [
            'activo' => true,
        ]);
    }

    public function inactiva(): static
    {
        return $this->state(fn (array $attributes) => [
            'activo' => false,
        ]);
    }

    public function conRangoFechas($inicio, $fin): static
    {
        return $this->state(fn (array $attributes) => [
            'fecha_inicio' => $inicio,
            'fecha_fin' => $fin,
        ]);
    }

    public function deTipo($tipo): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_baja' => $tipo,
        ]);
    }
}