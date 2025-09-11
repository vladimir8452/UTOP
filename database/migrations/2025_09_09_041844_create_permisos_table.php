<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_permiso', 60);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->text('descripcion')->nullable();
            $table->foreignId('funcionario_id')->constrained()->onDelete('cascade');
            $table->boolean('aprobado')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('funcionario_id');
            $table->index('fecha_inicio');
            $table->index('fecha_fin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permisos');
    }
};
