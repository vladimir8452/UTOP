<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Documento;

class DocumentoSeeder extends Seeder
{
    public function run(): void
    {
        // Genera 20 documentos de prueba
        Documento::factory()->count(20)->create();
    }
}
