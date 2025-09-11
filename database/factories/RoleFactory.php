<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre_rol' => $this->faker->unique()->randomElement(['Superadministrador', 'Administrador', 'Usuario']),
            'descripcion' => $this->faker->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Crear rol específico de Superadministrador
     */
    public function superadministrador(): static
    {
        return $this->state(fn(array $attributes) => [
            'nombre_rol' => 'Superadministrador',
            'descripcion' => 'Acceso completo a todo el sistema',
        ]);
    }

    /**
     * Crear rol específico de Administrador
     */
    public function administrador(): static
    {
        return $this->state(fn(array $attributes) => [
            'nombre_rol' => 'Administrador',
            'descripcion' => 'Acceso administrativo al sistema',
        ]);
    }

    /**
     * Crear rol específico de Usuario
     */
    public function usuario(): static
    {
        return $this->state(fn(array $attributes) => [
            'nombre_rol' => 'Usuario',
            'descripcion' => 'Usuario regular del sistema',
        ]);
    }
}
