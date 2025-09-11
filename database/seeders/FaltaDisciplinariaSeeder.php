<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FaltaDisciplinaria;
use App\Models\Funcionario;

class FaltaDisciplinariaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Opción 1: Crear faltas con funcionarios existentes
        if (Funcionario::count() > 0) {
            FaltaDisciplinaria::factory(15)->create([
                'funcionario_id' => Funcionario::inRandomOrder()->first()->id
            ]);
        } else {
            // Si no hay funcionarios, crear algunos primero
            $this->call(FuncionarioSeeder::class);
            FaltaDisciplinaria::factory(15)->create();
        }
        
        // Opción 2: Crear faltas específicas si lo prefieres
        /*
        $faltas = [
            [
                'descripcion' => 'Llegar tarde al trabajo sin justificación',
                'fecha' => '2023-05-15',
                'funcionario_id' => 1, // ID de un funcionario existente
                'tipo_gravedad' => 'leve'
            ],
            [
                'descripcion' => 'Falta de respeto a un superior',
                'fecha' => '2023-06-20',
                'funcionario_id' => 2, // ID de un funcionario existente
                'tipo_gravedad' => 'grave'
            ],
            [
                'descripcion' => 'Robo de propiedad de la empresa',
                'fecha' => '2023-07-10',
                'funcionario_id' => 3, // ID de un funcionario existente
                'tipo_gravedad' => 'muy grave'
            ]
        ];
        
        foreach ($faltas as $falta) {
            FaltaDisciplinaria::create($falta);
        }
        */
    }
}