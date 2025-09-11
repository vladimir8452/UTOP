<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre_usuario' => $this->faker->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'funcionario_id' => \App\Models\Funcionario::factory(),
            'role_id' => function () {
                return \App\Models\Role::inRandomOrder()->first()->id ?? \App\Models\Role::factory()->create()->id;
            },
            'remember_token' => \Illuminate\Support\Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Usuario con rol específico de Superadministrador
     */
    public function superadministrador(): static
    {
        return $this->state(fn(array $attributes) => [
            'role_id' => \App\Models\Role::where('nombre_rol', 'Superadministrador')->first()->id,
        ]);
    }

    /**
     * Usuario con rol específico de Administrador
     */
    public function administrador(): static
    {
        return $this->state(fn(array $attributes) => [
            'role_id' => \App\Models\Role::where('nombre_rol', 'Administrador')->first()->id,
        ]);
    }

    /**
     * Usuario con rol específico de Usuario
     */
    public function usuario(): static
    {
        return $this->state(fn(array $attributes) => [
            'role_id' => \App\Models\Role::where('nombre_rol', 'Usuario')->first()->id,
        ]);
    }

    /**
     * Usuario con contraseña específica
     */
    public function withPassword(string $password): static
    {
        return $this->state(fn(array $attributes) => [
            'password' => Hash::make($password),
        ]);
    }
}
