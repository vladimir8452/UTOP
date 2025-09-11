<?php

namespace Database\Factories;

use App\Models\Funcionario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

class FuncionarioFactory extends Factory
{
    protected $model = Funcionario::class;

    public function definition(): array
    {
        // Nos aseguramos de que exista el directorio public/images
        Storage::disk('public')->makeDirectory('images');

        // Generar imagen ficticia y obtener sólo el nombre de archivo
        $filename = $this->faker->image(
            Storage::disk('public')->path('images'),
            300,
            400,
            null,
            false
        );

        return [
            'foto_perfil'            => $filename ? 'images/' . $filename : 'images/default.png',
            'primer_nombre'          => $this->faker->firstName(),
            'segundo_nombre'         => $this->faker->optional(0.3)->firstName(),
            'primer_apellido'        => $this->faker->lastName(),
            'segundo_apellido'       => $this->faker->optional(0.5)->lastName(),
            'numero_carnet'          => $this->faker->unique()->numerify('########'),
            'expedido'               => $this->faker->randomElement(['LP', 'OR', 'PT', 'CB', 'SC', 'CH', 'TJ', 'BN', 'PA']),
            'sexo'                   => $this->faker->randomElement(['M', 'F']),
            'grado_jerarquico'       => $this->faker->randomElement([
                'OFICIAL',
                'SUBOFICIAL',
                'AGENTE',
                'COMANDANTE',
                'TENIENTE',
                'CAPITAN',
                'CORONEL',
            ]),
            'direccion'              => $this->faker->optional(0.7)->address(),
            'numero_celular'         => $this->faker->optional(0.9)->numerify('7########'),
            'correo_electronico'     => $this->faker->unique()->safeEmail(),
            'numero_escalafon'       => $this->faker->optional(0.8)->numerify('ES-####'),
            'numero_cuenta_bancaria' => $this->faker->optional(0.4)->numerify('################'),
            'estado_funcionario'     => $this->faker->randomElement([
                'ACTIVO',
                'SUSPENDIDO',
                'BAJA',
                'BAJA MEDICA',
                'DE VACACIONES',
                'EN PERMISO',
                'BAJA DEFINITIVA',
            ]),
            'created_at'             => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at'             => now(),
        ];
    }

    // Métodos de estado
    public function activo(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'ACTIVO']);
    }

    public function suspendido(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'SUSPENDIDO']);
    }

    public function baja(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'BAJA']);
    }

    public function bajaMedica(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'BAJA MEDICA']);
    }

    public function deVacaciones(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'DE VACACIONES']);
    }

    public function enPermiso(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'EN PERMISO']);
    }

    public function bajaDefinitiva(): static
    {
        return $this->state(fn() => ['estado_funcionario' => 'BAJA DEFINITIVA']);
    }

    // Métodos de jerarquía
    public function oficial(): static
    {
        return $this->state(fn() => ['grado_jerarquico' => 'OFICIAL']);
    }

    public function comandante(): static
    {
        return $this->state(fn() => ['grado_jerarquico' => 'COMANDANTE']);
    }
}
