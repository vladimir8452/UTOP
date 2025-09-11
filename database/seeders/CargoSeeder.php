<?php

namespace Database\Seeders;

use App\Models\Cargo;
use Illuminate\Database\Seeder;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear cargos básicos del sistema policial
        $cargos = [
            [
                'nombre_cargo' => 'Director General',
                'descripcion' => 'Máxima autoridad ejecutiva de la institución, responsable de la dirección estratégica y toma de decisiones.'
            ],
            [
                'nombre_cargo' => 'Subdirector General',
                'descripcion' => 'Segundo al mando, apoya al Director General en la gestión institucional y asume sus funciones en su ausencia.'
            ],
            [
                'nombre_cargo' => 'Jefe de Recursos Humanos',
                'descripcion' => 'Responsable de la gestión del personal, capacitación, evaluación y bienestar de los funcionarios.'
            ],
            [
                'nombre_cargo' => 'Jefe de Operaciones',
                'descripcion' => 'Coordina las operaciones policiales, planifica y supervisa las actividades operativas diarias.'
            ],
            [
                'nombre_cargo' => 'Jefe de Inteligencia',
                'descripcion' => 'Responsable de la recopilación, análisis y distribución de información de inteligencia policial.'
            ],
            [
                'nombre_cargo' => 'Jefe de Investigaciones',
                'descripcion' => 'Dirige las actividades de investigación criminal y coordina con otras unidades especializadas.'
            ],
            [
                'nombre_cargo' => 'Jefe de Tránsito',
                'descripcion' => 'Supervisa las operaciones de tránsito vehicular y peatonal, control de infracciones y seguridad vial.'
            ],
            [
                'nombre_cargo' => 'Comandante de Sector',
                'descripcion' => 'Responsable de la supervisión y coordinación de las actividades policiales en un sector específico.'
            ],
            [
                'nombre_cargo' => 'Inspector',
                'descripcion' => 'Supervisa y coordina las actividades de un grupo de oficiales en operaciones de campo.'
            ],
            [
                'nombre_cargo' => 'Oficial de Policía',
                'descripcion' => 'Ejecuta las funciones básicas de policía: patrullaje, atención al público y mantenimiento del orden.'
            ],
            [
                'nombre_cargo' => 'Analista de Inteligencia',
                'descripcion' => 'Analiza información de inteligencia y elabora reportes para la toma de decisiones operativas.'
            ],
            [
                'nombre_cargo' => 'Investigador Criminal',
                'descripcion' => 'Realiza investigaciones especializadas en casos criminales y delitos contra la seguridad pública.'
            ],
            [
                'nombre_cargo' => 'Especialista en Tecnología',
                'descripcion' => 'Maneja y mantiene los sistemas tecnológicos de la institución, incluyendo equipos de comunicación.'
            ],
            [
                'nombre_cargo' => 'Administrativo',
                'descripcion' => 'Realiza funciones administrativas de apoyo a las diferentes unidades de la institución.'
            ],
            [
                'nombre_cargo' => 'Secretario/a',
                'descripcion' => 'Brinda apoyo secretarial y administrativo a las jefaturas y direcciones de la institución.'
            ]
        ];

        foreach ($cargos as $cargoData) {
            Cargo::firstOrCreate(
                ['nombre_cargo' => $cargoData['nombre_cargo']],
                $cargoData
            );
        }

        // Crear algunos cargos adicionales usando factory
        Cargo::factory()->count(5)->create();
    }
}