<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->string('foto_perfil', 255);
            $table->string('primer_nombre', 50);
            $table->string('segundo_nombre', 50)->nullable();
            $table->string('primer_apellido', 50);
            $table->string('segundo_apellido', 50)->nullable();
            $table->string('numero_carnet', 20)->unique();
            $table->string('expedido', 6);
            $table->char('sexo', 1);
            $table->string('grado_jerarquico', 50);
            $table->string('direccion', 100)->nullable();
            $table->string('numero_celular', 20)->nullable();
            $table->string('correo_electronico', 50)->nullable();
            $table->string('numero_escalafon', 20)->nullable();
            $table->string('numero_cuenta_bancaria', 20)->nullable();
            $table->string('estado_funcionario', 60);
            $table->timestamps();
            $table->softDeletes();
            $table->index('numero_carnet');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
