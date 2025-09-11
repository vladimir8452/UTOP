<?php

namespace Database\Seeders;

use App\Models\CambioDestino;
use Illuminate\Database\Seeder;

class CambioDestinoSeeder extends Seeder
{
    public function run(): void
    {
        CambioDestino::factory()->count(50)->create();
    }
}