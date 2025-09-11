<?php

namespace Database\Seeders;

use App\Models\Comision;
use Illuminate\Database\Seeder;

class ComisionSeeder extends Seeder
{
    public function run(): void
    {
        Comision::factory()->count(40)->create();
    }
}