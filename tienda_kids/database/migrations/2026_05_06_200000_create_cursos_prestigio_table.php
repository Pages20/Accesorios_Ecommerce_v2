<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: Tabla de Cursos de Prestigio
 *
 * Esta tabla almacena cursos especiales de empresas reconocidas
 * como Microsoft, Oracle, Google, IBM, etc.
 * Son cursos por tiempo limitado (como un noticiero de oportunidades)
 * y tienen un peso diferente al catálogo normal.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos_prestigio', function (Blueprint $table) {
            $table->id();

            // Nombre del curso de prestigio
            $table->string('titulo');

            // Descripción detallada del curso
            $table->text('descripcion');

            // URL amigable para SEO
            $table->string('slug')->unique();

            // Empresa que ofrece el curso (Microsoft, Oracle, Google, etc.)
            $table->string('empresa');

            // Logo de la empresa (imagen)
            $table->string('logo_empresa')->nullable();

            // Categoría del curso
            $table->string('categoria');

            // Enlace al curso externo
            $table->string('enlace_externo');

            // Imagen de portada del curso
            $table->string('imagen')->nullable();

            // Fecha hasta cuándo está disponible este curso
            // NULL = disponible indefinidamente
            $table->timestamp('disponible_hasta')->nullable();

            // Si está activo y visible en el sitio
            $table->boolean('activo')->default(true);

            // Orden de aparición
            $table->integer('orden')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos_prestigio');
    }
};
