<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * MODELO: Curso
 *
 * Representa un curso gratuito del catálogo principal.
 * Estos cursos vienen de plataformas como Udemy, Coursera, etc.
 * El usuario espera 15 segundos antes de acceder al enlace.
 */
class Curso extends Model
{
    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'titulo',
        'descripcion',
        'contenido_completo',    // Texto largo para AdSense
        'lo_que_aprenderas',     // Lista de aprendizajes
        'requisitos',            // Requisitos previos
        'para_quien_es',         // A quién va dirigido
        'slug',
        'plataforma',
        'categoria',
        'nivel',
        'horas_aproximadas',
        'tiene_certificado',
        'instructor',
        'enlace_externo',
        'imagen',
        'activo',
        'orden',
        'nivel',
        'idioma',        // ← Agregar esta línea
        'horas_aproximadas',
    ];

    // Tipos de datos de cada campo
    protected $casts = [
        'tiene_certificado' => 'boolean',
        'activo'            => 'boolean',
    ];

    /**
     * Generar slug automáticamente desde el título
     * Ejemplo: "Python para Principiantes" → "python-para-principiantes"
     */
    protected static function boot()
    {
        parent::boot();

        // Al crear un nuevo registro
        static::creating(function ($curso) {
            $curso->slug = Str::slug($curso->titulo);
        });

        // Al actualizar un registro existente
        static::updating(function ($curso) {
            $curso->slug = Str::slug($curso->titulo);
        });
    }

    /**
     * Usar slug en lugar de ID en las URLs
     * Ejemplo: /curso/python-para-principiantes
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
