<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users');
            $table->string('titulo', 150);
            $table->text('descripcion');
            $table->date('fecha');
            $table->time('hora');
            $table->decimal('precio', 8, 2);
            $table->string('lugar', 200);
            $table->unsignedInteger('plazas_totales');
            $table->dateTime('fecha_publicacion')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};