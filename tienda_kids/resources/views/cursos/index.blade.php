{{-- Extendemos el layout base --}}
@extends('layouts.app')

@section('title', 'MiCursitoPe - Cursos Gratis Online con Certificado')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     HERO: Banner principal del sitio
     ═══════════════════════════════════════════════════════════ --}}
<div class="bg-gradient-to-r from-primary-700 to-primary-500 text-white">
    <div class="max-w-7xl mx-auto px-4 py-14 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            Aprende Gratis. Crece Profesionalmente.
        </h1>
        <p class="text-xl text-primary-100 mb-8 max-w-2xl mx-auto">
            Los mejores cursos gratuitos de Udemy, Coursera, Microsoft y más,
            reunidos en un solo lugar para ti.
        </p>

        {{-- Estadísticas rápidas --}}
        <div class="flex justify-center gap-8 text-center">
            <div>
                <div class="text-3xl font-bold">{{ \App\Models\Curso::where('activo', true)->count() }}+</div>
                <div class="text-primary-200 text-sm">Cursos Gratis</div>
            </div>
            <div>
                <div class="text-3xl font-bold">{{ \App\Models\CursoPrestigio::where('activo', true)->count() }}+</div>
                <div class="text-primary-200 text-sm">Certificaciones</div>
            </div>
            <div>
                <div class="text-3xl font-bold">100%</div>
                <div class="text-primary-200 text-sm">Gratis</div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- ═══════════════════════════════════════════════════════════
         ANUNCIO SUPERIOR (Google AdSense)
         ═══════════════════════════════════════════════════════════ --}}
    {{-- <div class="mb-8">
        <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-TU_ID"
             data-ad-slot="TU_SLOT" data-ad-format="horizontal"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div> --}}

    {{-- ═══════════════════════════════════════════════════════════
         SECCIÓN: Certificaciones de Prestigio (si hay disponibles)
         ═══════════════════════════════════════════════════════════ --}}
    @if($cursosPrestigio->count() > 0)
    <div class="mb-12">
        {{-- Encabezado tipo noticiero --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
                <h2 class="text-2xl font-bold text-gray-800">🏆 Certificaciones de Prestigio</h2>
                <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-full">TIEMPO LIMITADO</span>
            </div>
            <a href="{{ route('prestigio.index') }}" class="text-primary-600 hover:underline font-medium text-sm">
                Ver todas →
            </a>
        </div>

        {{-- Grid de cursos de prestigio --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cursosPrestigio as $prestigio)
            <a href="{{ route('prestigio.show', $prestigio->slug) }}" class="group">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-primary-200 transition">
                    {{-- Imagen del curso --}}
                    @if($prestigio->imagen)
                        <img src="{{ asset('storage/' . $prestigio->imagen) }}"
                             alt="{{ $prestigio->titulo }}"
                             class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                            <span class="text-white text-5xl">🏆</span>
                        </div>
                    @endif

                    <div class="p-4">
                        {{-- Empresa y badge --}}
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">
                                {{ $prestigio->empresa }}
                            </span>
                            {{-- Mostrar tiempo restante si tiene fecha límite --}}
                            @if($prestigio->disponible_hasta)
                                <span class="text-xs text-red-600 font-medium">
                                    ⏰ Hasta {{ $prestigio->disponible_hasta->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="font-bold text-gray-800 group-hover:text-primary-600 transition line-clamp-2">
                            {{ $prestigio->titulo }}
                        </h3>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════
         SECCIÓN: Catálogo principal de cursos gratuitos
         ═══════════════════════════════════════════════════════════ --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📚 Cursos Gratuitos</h2>

        {{-- Grid de cursos --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @forelse($cursos as $curso)
            <a href="{{ route('cursos.show', $curso->slug) }}" class="group">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-primary-200 transition h-full flex flex-col">

                    {{-- Imagen del curso --}}
                    @if($curso->imagen)
                        <img src="{{ asset('storage/' . $curso->imagen) }}"
                             alt="{{ $curso->titulo }}"
                             class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center">
                            <span class="text-white text-4xl">📚</span>
                        </div>
                    @endif

                    <div class="p-4 flex flex-col flex-grow">
                        {{-- Plataforma y categoría --}}
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs bg-primary-100 text-primary-700 px-2 py-1 rounded font-medium">
                                {{ $curso->plataforma }}
                            </span>
                            @if($curso->tiene_certificado)
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-medium">
                                    ✓ Certificado
                                </span>
                            @endif
                        </div>

                        {{-- Título --}}
                        <h3 class="font-bold text-gray-800 text-sm group-hover:text-primary-600 transition line-clamp-2 flex-grow">
                            {{ $curso->titulo }}
                        </h3>

                        {{-- Info adicional --}}
                        <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $curso->nivel }}</span>
                            @if($curso->horas_aproximadas > 0)
                                <span>{{ $curso->horas_aproximadas }}h</span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
            @empty
            {{-- Si no hay cursos aún --}}
            <div class="col-span-4 text-center py-16 text-gray-400">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-xl font-medium">No hay cursos disponibles aún</p>
                <p class="text-sm mt-2">Vuelve pronto, estamos agregando más cursos.</p>
            </div>
            @endforelse
        </div>

        {{-- Paginación --}}
        {{ $cursos->links() }}
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         ANUNCIO INFERIOR (Google AdSense)
         ═══════════════════════════════════════════════════════════ --}}
    {{-- <div class="mt-8">
        <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-TU_ID"
             data-ad-slot="TU_SLOT" data-ad-format="auto"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div> --}}

</div>
@endsection
