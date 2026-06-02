{{-- Extendemos el layout base --}}
@extends('layouts.app')

@section('title', $curso->titulo . ' - MiCursitoPe')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    <a href="{{ route('prestigio.index') }}"
       class="inline-flex items-center gap-2 text-blue-600 hover:underline mb-6 font-medium">
        ← Volver a Certificaciones
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Imagen --}}
        @if($curso->imagen)
            <img src="{{ asset('storage/' . $curso->imagen) }}"
                 alt="{{ $curso->titulo }}"
                 class="w-full h-72 object-cover">
        @else
            <div class="w-full h-72 bg-gradient-to-br from-blue-500 to-blue-800 flex items-center justify-center">
                <span class="text-white text-7xl">🏆</span>
            </div>
        @endif

        <div class="p-8">

            {{-- Badges --}}
            <div class="flex flex-wrap gap-2 mb-4">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold">
                    🏢 {{ $curso->empresa }}
                </span>
                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $curso->categoria }}
                </span>
                @if($curso->disponible_hasta)
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">
                        ⏰ Disponible hasta {{ $curso->disponible_hasta->format('d/m/Y') }}
                    </span>
                @endif
            </div>

            {{-- Título --}}
            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $curso->titulo }}</h1>

            {{-- Descripción --}}
            <p class="text-gray-600 text-lg mb-8 leading-relaxed">{{ $curso->descripcion }}</p>

            {{-- ═══════════════════════════════════════════════════
                 ANUNCIO INTERMEDIO (Google AdSense)
                 ═══════════════════════════════════════════════════ --}}
            {{-- Activar cuando tengas AdSense aprobado --}}

            {{-- ═══════════════════════════════════════════════════
                 CONTADOR DE 15 SEGUNDOS
                 ═══════════════════════════════════════════════════ --}}
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-8 text-center">

                <h2 class="text-2xl font-bold text-gray-800 mb-2">🎓 Acceder a la certificación</h2>
                <p class="text-gray-500 mb-6">Espera unos segundos para obtener tu acceso gratuito</p>

                {{-- Contador circular --}}
                <div class="mb-6">
                    <div class="relative inline-flex items-center justify-center">
                        <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="54" fill="none" stroke="#dbeafe" stroke-width="8"/>
                            <circle cx="60" cy="60" r="54" fill="none" stroke="#2563eb"
                                    stroke-width="8" stroke-linecap="round"
                                    stroke-dasharray="339.3" stroke-dashoffset="0"
                                    id="circuloProgreso"/>
                        </svg>
                        <span id="contador" class="absolute text-5xl font-bold text-blue-700">
                            {{ $delay }}
                        </span>
                    </div>
                    <p class="text-gray-600 mt-3">
                        Espera <span id="tiempoTexto" class="font-bold text-blue-700">{{ $delay }}</span> segundos...
                    </p>
                </div>

                {{-- Formulario y botón --}}
                <form id="formularioAcceso"
                      method="GET"
                      action="{{ route('prestigio.redirigir', $curso->slug) }}">
                    @csrf
                    <button type="submit"
                            id="btnAcceso"
                            disabled
                            class="w-full max-w-sm py-4 px-8 rounded-xl text-lg font-bold transition-all
                                   bg-gray-300 text-gray-500 cursor-not-allowed">
                        ⏳ Espera {{ $delay }} segundos...
                    </button>
                </form>

                <p class="text-xs text-gray-400 mt-4">
                    Certificación oficial gratuita. El acceso se abrirá en una nueva pestaña.
                </p>
            </div>

        </div>
    </div>
</div>

{{-- JavaScript del contador (igual que en show.blade.php) --}}
<script>
    let tiempoRestante   = {{ $delay }};
    const totalSegundos  = {{ $delay }};
    const circunferencia = 339.3;

    const btnAcceso       = document.getElementById('btnAcceso');
    const contador        = document.getElementById('contador');
    const tiempoTexto     = document.getElementById('tiempoTexto');
    const circuloProgreso = document.getElementById('circuloProgreso');
    const formulario      = document.getElementById('formularioAcceso');

    const intervalo = setInterval(() => {
        tiempoRestante--;
        contador.textContent    = tiempoRestante;
        tiempoTexto.textContent = tiempoRestante;

        const progreso = (tiempoRestante / totalSegundos);
        const offset   = circunferencia * (1 - progreso);
        circuloProgreso.style.strokeDashoffset = offset;

        if (tiempoRestante <= 0) {
            clearInterval(intervalo);
            btnAcceso.disabled = false;
            btnAcceso.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
            btnAcceso.classList.add('bg-blue-600', 'hover:bg-blue-700', 'text-white', 'cursor-pointer', 'shadow-lg');
            btnAcceso.textContent = '✅ ¡Acceso desbloqueado! Ir a la certificación';
            contador.textContent  = '✓';
        }
    }, 1000);

    formulario.addEventListener('submit', function(e) {
        if (tiempoRestante > 0) {
            e.preventDefault();
            alert('⏳ Por favor espera ' + tiempoRestante + ' segundos más.');
        }
    });
</script>

@endsection
