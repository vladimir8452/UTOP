<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sancion;
use App\Models\Funcionario;

class SancionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Opción 1: Crear sanciones con funcionarios existentes
        if (Funcionario::count() > 0) {
            Sancion::factory(15)->create([
                'funcionario_id' => Funcionario::inRandomOrder()->first()->id
            ]);
        } else {
            // Si no hay funcionarios, crear algunos primero
            $this->call(FuncionarioSeeder::class);
            Sancion::factory(15)->create();
        }
        
        // Opción 2: Crear sanciones específicas si lo prefieres
        /*
        $sanciones = [
            [
                'tipo_sancion' => 'Amonestación verbal',
                'descripcion' => 'Llegar tarde repetidamente sin justificación',
                'fecha_inicio' => '2023-05-15',
                'fecha_fin' => '2023-05-15',
                'funcionario_id' => 1, // ID de un funcionario existente
                'activa' => false
            ],
            [
                'tipo_sancion' => 'Suspensión',
                'descripcion' => 'Falta de respeto a un compañero',
                'fecha_inicio' => '2023-06-20',
                'fecha_fin' => '2023-06-25',
                'funcionario_id' => 2, // ID de un funcionario existente
                'activa' => false
            ],
            [
                'tipo_sancion' => 'Amonestación escrita',
                'descripcion' => 'Incumplimiento de normas de seguridad',
                'fecha_inicio' => '2023-07-10',
                'fecha_fin' => '2023-08-10',
                'funcionario_id' => 3, // ID de un funcionario existente
                'activa' => true
            ]
        ];
        
        foreach ($sanciones as $sancion) {
            Sancion::create($sancion);
        }
        */
    }
}