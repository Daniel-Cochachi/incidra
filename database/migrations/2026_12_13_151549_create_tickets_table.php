<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 30)->unique();

            $table->string('titulo', 150);
            $table->text('descripcion');

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete();

            $table->foreignId('solicitante_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->foreignId('tecnico_id')
                ->nullable()
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->string('prioridad', 20)
                ->default('media');

            $table->string('estado', 30)
                ->default('abierto');

            $table->timestamp('fecha_resolucion')->nullable();
            $table->timestamp('fecha_cierre')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
