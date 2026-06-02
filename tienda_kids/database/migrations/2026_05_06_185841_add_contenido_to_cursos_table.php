<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: Agregar campos de contenido a la tabla cursos
 * Estos campos ayudan a cumplir los requisitos de Google AdSense
 * y mejoran el SEO del sitio
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            // Texto largo descriptivo del curso (para AdSense y SEO)
            $table->longText('contenido_completo')->nullable()->after('descripcion');

            // Lista de lo que aprenderá el usuario
            $table->text('lo_que_aprenderas')->nullable()->after('contenido_completo');

            // Requisitos previos del curso
            $table->text('requisitos')->nullable()->after('lo_que_aprenderas');

            // A quién va dirigido el curso
            $table->text('para_quien_es')->nullable()->after('requisitos');
        });
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn([
                'contenido_completo',
                'lo_que_aprenderas',
                'requisitos',
                'para_quien_es',
            ]);
        });
    }
};