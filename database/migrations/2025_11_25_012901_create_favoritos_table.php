<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_usuario')->constrained('usuarios')->onDelete('cascade');
            $table->string('id_externo');
            $table->string('tipo');
            $table->string('nombre');
            $table->json('datos');
            $table->timestamps();

            $table->unique(['id_usuario', 'id_externo', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
