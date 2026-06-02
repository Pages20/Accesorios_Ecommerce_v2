<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\CursoPrestigio;
use Illuminate\Http\Request;

/**
 * CONTROLLER: CursoController
 *
 * Maneja toda la lógica del sitio público:
 * - Página de inicio con catálogo de cursos
 * - Página individual de cada curso
 * - Redirección al enlace real después de 15 segundos
 * - Sección de cursos de prestigio
 */
class CursoController extends Controller
{
    /**
     * PÁGINA DE INICIO
     * Muestra el catálogo principal de cursos gratuitos
     * y los cursos de prestigio más recientes
     */
    public function index()
    {
        // Obtener todos los cursos activos ordenados
        $cursos = Curso::where('activo', true)
            ->orderBy('orden')
            ->paginate(16); // 16 cursos por página (grilla 4x4)

        // Obtener cursos de prestigio activos y disponibles
        $cursosPrestigio = CursoPrestigio::where('activo', true)
            ->where(function ($query) {
                // Traer los que no tienen fecha límite
                $query->whereNull('disponible_hasta')
                    // O los que aún no han vencido
                    ->orWhere('disponible_hasta', '>', now());
            })
            ->orderBy('orden')
            ->limit(6) // Solo los 6 más recientes en el inicio
            ->get();

        return view('cursos.index', compact('cursos', 'cursosPrestigio'));
    }

    /**
     * PÁGINA INDIVIDUAL DEL CURSO
     * Muestra los detalles del curso y el contador de 15 segundos
     */
    public function show(Curso $curso)
    {
        // Si el curso no está activo, mostrar error 404
        if (!$curso->activo) {
            abort(404);
        }

        // Buscar cursos relacionados (misma categoría, diferentes al actual)
        $relacionados = Curso::where('categoria', $curso->categoria)
            ->where('id', '!=', $curso->id)
            ->where('activo', true)
            ->limit(4)
            ->get();

        return view('cursos.show', [
            'curso'       => $curso,
            'relacionados' => $relacionados,
            'delay'       => 15, // Segundos de espera antes de mostrar enlace
        ]);
    }

    /**
     * REDIRECCIÓN AL CURSO REAL
     * Se ejecuta cuando el usuario hace clic después de esperar
     * Registra el clic y redirige al enlace externo
     */
    public function redirigir(Curso $curso)
    {
        // Si el curso no está activo, mostrar error 404
        if (!$curso->activo) {
            abort(404);
        }

        // Redirigir al enlace real del curso (Udemy, Coursera, etc.)
        return redirect($curso->enlace_externo);
    }

    /**
     * PÁGINA DE CURSOS DE PRESTIGIO
     * Muestra todos los cursos de empresas reconocidas
     * como un noticiero de oportunidades por tiempo limitado
     */
    public function prestigio()
    {
        // Obtener solo los cursos disponibles (no vencidos)
        $cursosPrestigio = CursoPrestigio::where('activo', true)
            ->where(function ($query) {
                $query->whereNull('disponible_hasta')
                    ->orWhere('disponible_hasta', '>', now());
            })
            ->orderBy('orden')
            ->paginate(12);

        return view('cursos.prestigio', compact('cursosPrestigio'));
    }

    /**
     * PÁGINA INDIVIDUAL DE CURSO DE PRESTIGIO
     * Muestra detalles y contador de 15 segundos
     */
    public function showPrestigio(CursoPrestigio $curso)
    {
        // Verificar que esté activo y disponible
        if (!$curso->activo || !$curso->estaDisponible()) {
            abort(404);
        }

        return view('cursos.show-prestigio', [
            'curso' => $curso,
            'delay' => 15,
        ]);
    }

    /**
     * REDIRECCIÓN DE CURSO DE PRESTIGIO
     * Redirige al curso de prestigio después de esperar
     */
    public function redirigirPrestigio(CursoPrestigio $curso)
    {
        if (!$curso->activo || !$curso->estaDisponible()) {
            abort(404);
        }

        return redirect($curso->enlace_externo);
    }
}
