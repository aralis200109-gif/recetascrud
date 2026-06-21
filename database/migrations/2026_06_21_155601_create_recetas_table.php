<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recetas', function (Blueprint $table) {
            $table->id();

            // 🍽️ datos de la receta
            $table->string('nombre');
            $table->text('descripcion')->nullable();

            // 🔗 relación con tipo_recetas
            $table->foreignId('tipo_id')
                  ->constrained('tipo_recetas')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recetas');
    }
};
