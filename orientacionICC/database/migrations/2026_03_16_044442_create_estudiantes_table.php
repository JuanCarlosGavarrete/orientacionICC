<?php
// database/migrations/2026_03_16_044442_create_estudiantes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Este método se ejecuta cuando haces php artisan migrate
     */
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            // ID autoincrementable
            $table->id();
            
            // Nombre del estudiante (varchar 100, no puede ser nulo)
            $table->string('nombre', 100);
            
            // Número de identidad (único para evitar duplicados)
            $table->string('numero_identidad', 20)->unique();
            
            // Colegio de procedencia
            $table->string('colegio', 150);
            
            // created_at y updated_at (fechas de creación y actualización)
            $table->timestamps();
            
            // Índices para mejorar búsquedas
            $table->index('numero_identidad');
        });
    }

    /**
     * Reverse the migrations.
     * Este método se ejecuta cuando haces php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};