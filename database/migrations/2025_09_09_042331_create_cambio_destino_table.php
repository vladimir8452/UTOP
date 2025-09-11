<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cambio_destino', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained()->onDelete('cascade');
            $table->string('unidad_destino', 50);
            $table->date('fecha_destino');
            $table->string('destino_anterior', 50)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('funcionario_id');
            $table->index('fecha_destino');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cambio_destino');
    }
};
