<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('slug')->unique();
            $table->string('plataforma');
            $table->string('categoria');
            $table->string('nivel');
            $table->integer('horas_aproximadas')->default(0);
            $table->boolean('tiene_certificado')->default(true);
            $table->string('instructor')->nullable();
            $table->string('enlace_externo');
            $table->string('imagen')->nullable();
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};