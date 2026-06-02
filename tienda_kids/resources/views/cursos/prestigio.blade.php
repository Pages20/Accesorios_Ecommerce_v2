{{-- Extendemos el layout base --}}
@extends('layouts.app')

@section('title', 'Certificaciones de Prestigio - Microsoft, Oracle, Google | MiCursitoPe')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     HERO: Banner de certificaciones
     ═══════════════════════════════════════════════════════════ --}}
<div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 py-14 text-center">

        {{-- Badge de "en vivo" tipo noticiero --}}
        <div class="flex justify-center mb-4">
            <span class="flex items-center gap-2 bg-red-600 text-white text-sm font-bold px-4 py-2 rounded-full">
                <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                DISPONIBLE POR TIEMPO LIMITADO
            </span>
        </div>

        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            🏆 Certificaciones de Prestigio
        </h1>
        <p class="text-xl text-blue-100 max-w-2xl mx-auto">
            Cursos oficiales de Microsoft, Oracle, Google, IBM y otras empresas líderes.
            Obtén certificados que valen en el mercado laboral. ¡Completamente gratis!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Grid de certificaciones --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($cursosPrestigio as $curso)
        <a href="{{ route('prestigio.show', $curso->slug) }}" class="group">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:border-blue-200 transition h-full flex flex-col">

                {{-- Imagen --}}
                @if($curso->imagen)
                    <img src="{{ asset('storage/' . $curso->imagen) }}"
                         alt="{{ $curso->titulo }}"
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-blue-800 flex items-center justify-center">
                        <span class="text-white text-6xl">🏆</span>
                    </div>
                @endif

                <div class="p-5 flex flex-col flex-grow">

                    {{-- Empresa y tiempo restante --}}
                    <div class="flex items-center justify-between mb-3">
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">
                            {{ $curso->empresa }}
                        </span>
                        @if($curso->disponible_hasta)
                            <span class="text-red-600 text-xs font-medium">
                                ⏰ Hasta {{ $curso->disponible_hasta->format('d M Y') }}
                            </span>
                        @else
                            <span class="text-green-600 text-xs font-medium">
                                ✓ Sin fecha límite
                            </span>
                        @endif
                    </div>

                    {{-- Título --}}
                    <h2 class="font-bold text-gray-800 text-lg group-hover:text-blue-600 transition line-clamp-2 flex-grow">
                        {{ $curso->titulo }}
                    </h2>

                    {{-- Descripción corta --}}
                    <p class="text-gray-500 text-sm mt-2 line-clamp-2">
                        {{ $curso->descripcion }}
                    </p>

                    {{-- Botón --}}
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-primary-600 font-semibold text-sm group-hover:underline">
                            Ver certificación →
                        </span>
                    </div>
                </div>
            </div>
        </a>
        @empty
        {{-- Si no hay certificaciones aún --}}
        <div class="col-span-3 text-center py-16 text-gray-400">
            <div class="text-6xl mb-4">🔍</div>
            <p class="text-xl font-medium">No hay certificaciones disponibles en este momento</p>
            <p class="text-sm mt-2">Vuelve pronto, agregamos nuevas oportunidades regularmente.</p>
        </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="mt-8">
        {{ $cursosPrestigio->links() }}
    </div>

</div>
@endsection
