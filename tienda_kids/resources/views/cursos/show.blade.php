{{-- Extendemos el layout base --}}
@extends('layouts.app')

@section('title', $curso->titulo . ' - MiCursitoPe')
@section('descripcion', $curso->descripcion)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- Link para volver al catálogo --}}
    <a href="{{ route('cursos.index') }}"
       class="inline-flex items-center gap-2 text-blue-600 hover:underline mb-6 font-medium">
        ← Volver al catálogo
    </a>

    {{-- ═══════════════════════════════════════════════════════════
         ANUNCIO SUPERIOR
         Google AdSense paga más cuando el anuncio está ARRIBA
         Descomentar cuando tengas AdSense aprobado
         ═══════════════════════════════════════════════════════════ --}}
    {{--
    <div class="mb-6 bg-gray-100 rounded-xl p-2 text-center">
        <p class="text-xs text-gray-400 mb-1">Publicidad</p>
        <ins class="adsbygoogle" style="display:block"
             data-ad-client="ca-pub-TU_ID_AQUI"
             data-ad-slot="TU_SLOT_AQUI"
             data-ad-format="horizontal"
             data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>
    --}}

    {{-- ═══════════════════════════════════════════════════════════
         CARD PRINCIPAL DEL CURSO
         ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Imagen de portada --}}
        @if($curso->imagen)
            <img src="{{ asset('storage/' . $curso->imagen) }}"
                 alt="{{ $curso->titulo }}"
                 class="w-full h-64 md:h-80 object-cover">
        @else
            {{-- Imagen por defecto si no hay portada --}}
            <div class="w-full h-64 md:h-80 bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center">
                <span class="text-white text-8xl">📚</span>
            </div>
        @endif

        <div class="p-6 md:p-10">

            {{-- ── Badges de información ────────────────────────────── --}}
            <div class="flex flex-wrap gap-2 mb-5">

                {{-- Plataforma --}}
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $curso->plataforma }}
                </span>

                {{-- Categoría --}}
                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $curso->categoria }}
                </span>

                {{-- Nivel --}}
                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $curso->nivel }}
                </span>
                {{-- Idioma --}}
                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm font-semibold">
                    🌐 {{ $curso->idioma }}
                </span>

                {{-- Certificado --}}
                @if($curso->tiene_certificado)
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                        🏅 Con Certificado
                    </span>
                @endif

            </div>

            {{-- ── Título del curso ─────────────────────────────────── --}}
            <h1 class="text-2xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                {{ $curso->titulo }}
            </h1>

            {{-- ── Info adicional ───────────────────────────────────── --}}
            <div class="flex flex-wrap gap-6 text-gray-500 text-sm mb-6">
                @if($curso->instructor)
                    <span class="flex items-center gap-1">
                        👨‍🏫 <span>{{ $curso->instructor }}</span>
                    </span>
                @endif
                @if($curso->horas_aproximadas > 0)
                    <span class="flex items-center gap-1">
                        ⏱️ <span>{{ $curso->horas_aproximadas }} horas de contenido</span>
                    </span>
                @endif
            </div>

            {{-- ── Descripción del curso ────────────────────────────── --}}
            {{-- IMPORTANTE: Este texto ayuda a que Google AdSense apruebe --}}
            {{-- el sitio porque demuestra que hay contenido de calidad --}}
            <div class="bg-gray-50 rounded-xl p-5 mb-8 border border-gray-100">
                <h2 class="font-bold text-gray-700 mb-2 text-sm uppercase tracking-wide">
                    📋 Sobre este curso
                </h2>
                <p class="text-gray-600 leading-relaxed text-base">
                    {{ $curso->descripcion }}
                </p>
            </div>

                        {{-- ── Lo que aprenderás ───────────────────────────────── --}}
            @if($curso->lo_que_aprenderas)
            <div class="mb-6">
                <h2 class="font-bold text-gray-800 text-lg mb-3">
                    ✅ Lo que aprenderás
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    @foreach(explode("\n", $curso->lo_que_aprenderas) as $item)
                        @if(trim($item))
                        <div class="flex items-start gap-2 text-gray-600 text-sm">
                            <span class="text-green-500 mt-0.5">✓</span>
                            <span>{{ trim($item) }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ── Contenido completo ───────────────────────────────── --}}
            @if($curso->contenido_completo)
            <div class="mb-6 bg-gray-50 rounded-xl p-5 border border-gray-100">
                <h2 class="font-bold text-gray-800 text-lg mb-3">
                    📋 Descripción completa
                </h2>
                <div class="text-gray-600 leading-relaxed text-sm whitespace-pre-line">
                    {{ $curso->contenido_completo }}
                </div>
            </div>
            @endif

            {{-- ── Requisitos ───────────────────────────────────────── --}}
            @if($curso->requisitos)
            <div class="mb-6">
                <h2 class="font-bold text-gray-800 text-lg mb-3">
                    📌 Requisitos
                </h2>
                <ul class="space-y-1">
                    @foreach(explode("\n", $curso->requisitos) as $item)
                        @if(trim($item))
                        <li class="flex items-start gap-2 text-gray-600 text-sm">
                            <span class="text-blue-500 mt-0.5">•</span>
                            <span>{{ trim($item) }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- ── Para quién es ────────────────────────────────────── --}}
            @if($curso->para_quien_es)
            <div class="mb-8">
                <h2 class="font-bold text-gray-800 text-lg mb-3">
                    👥 ¿Para quién es este curso?
                </h2>
                <ul class="space-y-1">
                    @foreach(explode("\n", $curso->para_quien_es) as $item)
                        @if(trim($item))
                        <li class="flex items-start gap-2 text-gray-600 text-sm">
                            <span class="text-blue-500 mt-0.5">•</span>
                            <span>{{ trim($item) }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- ═══════════════════════════════════════════════════════
                 ANUNCIO INTERMEDIO (in-article)
                 Este formato paga bien porque está dentro del contenido
                 Descomentar cuando tengas AdSense aprobado
                 ═══════════════════════════════════════════════════════ --}}
            {{--
            <div class="my-8 bg-gray-50 rounded-xl p-3 text-center">
                <p class="text-xs text-gray-400 mb-1">Publicidad</p>
                <ins class="adsbygoogle" style="display:block;text-align:center;"
                     data-ad-layout="in-article"
                     data-ad-format="fluid"
                     data-ad-client="ca-pub-TU_ID_AQUI"
                     data-ad-slot="TU_SLOT_AQUI"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>
            --}}

            {{-- ═══════════════════════════════════════════════════════
                 SISTEMA DE ESPERA DE 15 SEGUNDOS
                 ═══════════════════════════════════════════════════════ --}}
            <div class="border-2 border-blue-200 rounded-2xl overflow-hidden">

                {{-- Header del bloque de acceso --}}
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">🎓 Acceder al curso gratis</h2>
                    <p class="text-blue-100 text-sm mt-1">
                        Por favor espera unos segundos para obtener tu enlace de acceso
                    </p>
                </div>

                {{-- Cuerpo del bloque --}}
                <div class="bg-blue-50 p-8 text-center">

                    {{-- Círculo contador animado --}}
                    <div class="mb-6 flex justify-center">
                        <div class="relative inline-flex items-center justify-center">

                            {{-- Círculo SVG animado --}}
                            <svg class="w-36 h-36 transform -rotate-90" viewBox="0 0 120 120">
                                {{-- Fondo del círculo --}}
                                <circle cx="60" cy="60" r="54"
                                        fill="none"
                                        stroke="#dbeafe"
                                        stroke-width="8"/>
                                {{-- Círculo de progreso (se anima con JS) --}}
                                <circle cx="60" cy="60" r="54"
                                        fill="none"
                                        stroke="#2563eb"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-dasharray="339.3"
                                        stroke-dashoffset="0"
                                        id="circuloProgreso"/>
                            </svg>

                            {{-- Número en el centro del círculo --}}
                            <span id="contador"
                                  class="absolute text-5xl font-bold text-blue-700">
                                {{ $delay }}
                            </span>
                        </div>
                    </div>

                    {{-- Texto del contador --}}
                    <p class="text-gray-600 mb-6 text-lg">
                        Tu enlace estará disponible en
                        <span id="tiempoTexto" class="font-bold text-blue-700">{{ $delay }}</span>
                        segundos...
                    </p>

                    {{-- ── BOTÓN DE ACCESO ─────────────────────────────── --}}
                    {{-- Empieza deshabilitado, se activa al terminar el contador --}}
                    <form id="formularioAcceso"
                          method="GET"
                          action="{{ route('cursos.redirigir', $curso->slug) }}"
                          target="_blank">
                        @csrf

                        <button type="submit"
                                id="btnAcceso"
                                disabled
                                class="w-full max-w-md py-4 px-8 rounded-xl text-lg font-bold
                                       transition-all duration-300
                                       bg-gray-300 text-gray-400 cursor-not-allowed
                                       border-2 border-gray-300">
                            ⏳ Espera {{ $delay }} segundos para acceder...
                        </button>
                    </form>

                    {{-- Nota informativa --}}
                    <p class="text-xs text-gray-400 mt-4">
                        ✅ El curso es 100% gratuito.
                        Se abrirá en una nueva pestaña.
                    </p>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════
                 ANUNCIO INFERIOR
                 Descomentar cuando tengas AdSense aprobado
                 ═══════════════════════════════════════════════════════ --}}
            {{--
            <div class="mt-8 bg-gray-50 rounded-xl p-3 text-center">
                <p class="text-xs text-gray-400 mb-1">Publicidad</p>
                <ins class="adsbygoogle" style="display:block"
                     data-ad-client="ca-pub-TU_ID_AQUI"
                     data-ad-slot="TU_SLOT_AQUI"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>
            --}}

        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         CURSOS RELACIONADOS
         ═══════════════════════════════════════════════════════════ --}}
    @if($relacionados->count() > 0)
    <div class="mt-12">
        <h3 class="text-xl font-bold text-gray-800 mb-6">
            📚 Cursos relacionados en {{ $curso->categoria }}
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($relacionados as $rel)
            <a href="{{ route('cursos.show', $rel->slug) }}" class="group">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-blue-200 transition">

                    @if($rel->imagen)
                        <img src="{{ asset('storage/' . $rel->imagen) }}"
                             alt="{{ $rel->titulo }}"
                             class="w-full h-32 object-cover">
                    @else
                        <div class="w-full h-32 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <span class="text-white text-3xl">📚</span>
                        </div>
                    @endif

                    <div class="p-3">
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded font-medium">
                            {{ $rel->plataforma }}
                        </span>
                        <h4 class="font-bold text-sm text-gray-800 mt-2 group-hover:text-blue-600 transition line-clamp-2">
                            {{ $rel->titulo }}
                        </h4>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

{{-- ═══════════════════════════════════════════════════════════════════
     JAVASCRIPT: Lógica del contador de 15 segundos
     ═══════════════════════════════════════════════════════════════════ --}}
<script>
    // ── Configuración ─────────────────────────────────────────────────
    let tiempoRestante   = {{ $delay }};      // Segundos de espera
    const totalSegundos  = {{ $delay }};      // Total para calcular el porcentaje
    const circunferencia = 339.3;             // Circunferencia del círculo SVG (2*π*54)

    // ── Referencias a elementos del HTML ──────────────────────────────
    const btnAcceso       = document.getElementById('btnAcceso');
    const contador        = document.getElementById('contador');
    const tiempoTexto     = document.getElementById('tiempoTexto');
    const circuloProgreso = document.getElementById('circuloProgreso');
    const formulario      = document.getElementById('formularioAcceso');

    // ── Iniciar el contador (cada 1 segundo) ──────────────────────────
    const intervalo = setInterval(() => {
        tiempoRestante--;                           // Restar 1 segundo

        // Actualizar el número visible
        contador.textContent    = tiempoRestante;
        tiempoTexto.textContent = tiempoRestante;

        // Animar el círculo SVG (se va vaciando)
        const progreso = tiempoRestante / totalSegundos;
        circuloProgreso.style.strokeDashoffset = circunferencia * (1 - progreso);

        // ── Cuando llega a 0: activar el botón ────────────────────────
        if (tiempoRestante <= 0) {
            clearInterval(intervalo);              // Detener el contador

            // Cambiar apariencia del botón a VERDE (activo)
            btnAcceso.disabled = false;
            btnAcceso.classList.remove(
                'bg-gray-300', 'text-gray-400',
                'cursor-not-allowed', 'border-gray-300'
            );
            btnAcceso.classList.add(
                'bg-blue-600', 'hover:bg-blue-700',
                'text-white', 'cursor-pointer',
                'shadow-lg', 'border-blue-600',
                'transform', 'hover:scale-105'
            );
            btnAcceso.textContent = '✅ ¡Acceso desbloqueado! Ir al curso ahora →';

            // Actualizar el contador visual
            contador.textContent = '✓';
            contador.classList.add('text-blue-600');
            circuloProgreso.style.stroke = '#16a34a'; // Verde al completar
        }

    }, 1000); // Cada 1000ms = 1 segundo

    // ── Seguridad: evitar envío antes de tiempo ────────────────────────
    formulario.addEventListener('submit', function(e) {
        if (tiempoRestante > 0) {
            e.preventDefault();
            alert('⏳ Por favor espera ' + tiempoRestante + ' segundos más para obtener el enlace.');
        }
    });
</script>

@endsection
