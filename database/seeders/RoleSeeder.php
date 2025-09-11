<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear los 3 roles específicos
        Role::create([
            'nombre_rol' => 'Superadministrador',
            'descripcion' => 'Acceso completo a todo el sistema con todos los privilegios'
        ]);

        Role::create([
            'nombre_rol' => 'Administrador',
            'descripcion' => 'Acceso administrativo para gestionar usuarios y funcionarios'
        ]);

        Role::create([
            'nombre_rol' => 'Usuario',
            'descripcion' => 'Usuario regular con acceso limitado al sistema'
        ]);

        // Opcional: crear roles adicionales de prueba
        // Role::factory()->count(5)->create();
    }
}
