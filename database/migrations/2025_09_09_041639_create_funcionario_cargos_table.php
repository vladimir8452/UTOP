<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('funcionario_cargos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained()->onDelete('cascade');
            $table->foreignId('cargo_id')->constrained()->onDelete('cascade');
            $table->string('tipo_area', 60);
            $table->timestamps();

            $table->unique(['funcionario_id', 'cargo_id']);
            $table->index('funcionario_id');
            $table->index('cargo_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funcionario_cargos');
    }
};
