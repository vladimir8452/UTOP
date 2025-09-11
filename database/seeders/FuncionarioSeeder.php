<?php

namespace Database\Seeders;

use App\Models\Funcionario;
use Illuminate\Database\Seeder;

class FuncionarioSeeder extends Seeder
{
    public function run(): void
    {
        // Ejemplos manuales
        Funcionario::create([
            'foto_perfil'            => 'images/default.png',
            'primer_nombre'          => 'JUAN',
            'segundo_nombre'         => 'CARLOS',
            'primer_apellido'        => 'PEREZ',
            'segundo_apellido'       => 'LOPEZ',
            'numero_carnet'          => '1234567',
            'expedido'               => 'LP',
            'sexo'                   => 'M',
            'grado_jerarquico'       => 'COMANDANTE',
            'direccion'              => 'Av. Bolívar #123, La Paz',
            'numero_celular'         => '71234567',
            'correo_electronico'     => 'juan.perez@polizia.bo',
            'numero_escalafon'       => 'ES-0001',
            'numero_cuenta_bancaria' => '1234567890123456',
            'estado_funcionario'     => 'ACTIVO',
        ]);

        Funcionario::create([
            'foto_perfil'            => 'images/user.png',
            'primer_nombre'          => 'MARIA',
            'segundo_nombre'         => 'ELENA',
            'primer_apellido'        => 'GARCIA',
            'segundo_apellido'       => 'MARTINEZ',
            'numero_carnet'          => '7654321',
            'expedido'               => 'CB',
            'sexo'                   => 'F',
            'grado_jerarquico'       => 'OFICIAL',
            'direccion'              => 'Calle Sucre #456, Cochabamba',
            'numero_celular'         => '77654321',
            'correo_electronico'     => 'maria.garcia@polizia.bo',
            'numero_escalafon'       => 'ES-0002',
            'numero_cuenta_bancaria' => null,
            'estado_funcionario'     => 'ACTIVO',
        ]);

        // Lote grande con el factory
        Funcionario::factory()->count(50)->create();

        // Algunos estados específicos
        Funcionario::factory()->count(5)->suspendido()->create();
        Funcionario::factory()->count(3)->baja()->create();
        Funcionario::factory()->count(10)->oficial()->activo()->create();
    }
}
