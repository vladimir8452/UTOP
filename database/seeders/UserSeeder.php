<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Funcionario;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Asegurarse de que existen los roles
        $roleSuperadmin = Role::where('nombre_rol', 'Superadministrador')->first();
        $roleAdmin = Role::where('nombre_rol', 'Administrador')->first();
        $roleUsuario = Role::where('nombre_rol', 'Usuario')->first();

        if (!$roleSuperadmin || !$roleAdmin || !$roleUsuario) {
            $this->call([RoleSeeder::class]);
            $roleSuperadmin = Role::where('nombre_rol', 'Superadministrador')->first();
            $roleAdmin = Role::where('nombre_rol', 'Administrador')->first();
            $roleUsuario = Role::where('nombre_rol', 'Usuario')->first();
        }

        // Asegurarse de que existen funcionarios
        if (Funcionario::count() == 0) {
            $this->call([FuncionarioSeeder::class]);
        }

        // Crear usuario Superadministrador
        $funcionarioSuperadmin = Funcionario::first();
        User::create([

            'nombre_usuario' => 'superadmin',
            'password' => Hash::make('password123'),
            'funcionario_id' => $funcionarioSuperadmin->id,
            'role_id' => $roleSuperadmin->id,
        ]);

        // Crear usuario Administrador
        $funcionarioAdmin = Funcionario::skip(1)->first();
        User::create([
            'nombre_usuario' => 'admin',
            'password' => Hash::make('password123'),
            'funcionario_id' => $funcionarioAdmin->id,
            'role_id' => $roleAdmin->id,
        ]);

        // Crear algunos usuarios regulares
        $funcionarios = Funcionario::whereNotIn('id', [$funcionarioSuperadmin->id, $funcionarioAdmin->id])
            ->take(10)
            ->get();

        foreach ($funcionarios as $funcionario) {
            User::create([
                'nombre_usuario' => strtolower($funcionario->primer_nombre . '.' . $funcionario->primer_apellido),
                'password' => Hash::make('password123'),
                'funcionario_id' => $funcionario->id,
                'role_id' => $roleUsuario->id,
            ]);
        }

        // Crear usuarios adicionales de prueba
        User::factory()
            ->count(15)
            ->create();
    }
}
