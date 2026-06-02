<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * MODELO: CursoPrestigio
 *
 * Representa cursos especiales de empresas reconocidas
 * como Microsoft, Oracle, Google, IBM, etc.
 * Estos cursos son por tiempo limitado.
 */
class CursoPrestigio extends Model
{
    protected $table = 'cursos_prestigio';
    protected $fillable = [
        'titulo',
        'descripcion',
        'slug',
        'empresa',
        'logo_empresa',
        'categoria',
        'enlace_externo',
        'imagen',
        'disponible_hasta',
        'activo',
        'orden',
    ];

    // Tipos de datos de cada campo
    protected $casts = [
        'activo'           => 'boolean',
        'disponible_hasta' => 'datetime', // Se convierte automáticamente a fecha
    ];

    /**
     * Generar slug automáticamente desde el título
     * Ejemplo: "Curso de Python Microsoft" → "curso-de-python-microsoft"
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
     * Ejemplo: /prestigio/curso-de-python-microsoft
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Verificar si el curso aún está disponible
     * Retorna true si no tiene fecha límite o si la fecha no ha pasado
     */
    public function estaDisponible(): bool
    {
        if (is_null($this->disponible_hasta)) {
            return true; // Sin fecha límite = siempre disponible
        }

        return now()->lt($this->disponible_hasta); // Comparar con fecha actual
    }
}
