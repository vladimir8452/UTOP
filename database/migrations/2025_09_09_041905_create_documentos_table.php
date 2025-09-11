<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_documento', 50);
            $table->string('ruta', 255);
            $table->foreignId('funcionario_id')->constrained()->onDelete('cascade');
            $table->boolean('aprobado')->default(false);
            $table->text('observaciones')->nullable();
            $table->date('fecha_emision')->nullable();
            $table->string('numero_memorandum', 50)->nullable();
            $table->foreignId('cargo_id')->nullable()->constrained('cargos')->onDelete('set null');
            $table->string('tipo_area', 100)->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('funcionario_id');
            $table->index('tipo_documento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
