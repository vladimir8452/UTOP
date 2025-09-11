<?php

namespace Database\Factories;

use App\Models\Documento;
use App\Models\Funcionario;
use App\Models\Cargo;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentoFactory extends Factory
{
    protected $model = Documento::class;

    public function definition(): array
    {
        return [
            'tipo_documento' => $this->faker->randomElement(['Memorandum', 'Informe', 'Resolución', 'Circular']),
            'ruta' => $this->faker->filePath(),
            'funcionario_id' => Funcionario::factory(),
            'aprobado' => $this->faker->boolean(),
            'observaciones' => $this->faker->optional()->sentence(),
            'fecha_emision' => $this->faker->optional()->date(),
            'numero_memorandum' => $this->faker->optional()->bothify('MEM-###/####'),
            'cargo_id' => Cargo::factory(),
            'tipo_area' => $this->faker->optional()->randomElement(['Administrativa', 'Financiera', 'Legal', 'Técnica']),
            'latitud' => $this->faker->optional()->latitude(-17.8, -17.2),
            'longitud' => $this->faker->optional()->longitude(-67.5, -66.9),
        ];
    }
}
