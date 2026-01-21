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
        Schema::create('petition_user', function (Blueprint $table) {
            // Es recomendable tener un ID propio, aunque sea tabla pivote
            $table->id();

            // Claves foráneas con borrado en cascada
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('petition_id')->constrained()->onDelete('cascade');

            $table->timestamps();

            // Evitar que el mismo usuario firme 2 veces la misma petición
            $table->unique(['user_id', 'petition_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petition_user');
    }
};
