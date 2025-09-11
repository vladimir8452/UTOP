<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faltas_disciplinarias', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 60);
            $table->date('fecha');
            $table->foreignId('funcionario_id')->constrained()->onDelete('cascade');
            $table->string('tipo_gravedad', 60);
            $table->timestamps();

            $table->index('funcionario_id');
            $table->index('fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faltas_disciplinarias');
    }
};
