<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo')->nullable();
            $table->string('profesor')->nullable();
            $table->string('color')->default('#6366f1');
            $table->string('icono')->default('bi-book');
            $table->text('descripcion')->nullable();
            $table->integer('creditos')->default(0);
            $table->string('aula')->nullable();
            $table->string('horario')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};
