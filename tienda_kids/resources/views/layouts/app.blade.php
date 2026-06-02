<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO: Título --}}
    <title>@yield('title', 'MiCursitoPe - Cursos Gratis Online con Certificado')</title>

    {{-- SEO: Descripción para Google --}}
    <meta name="description" content="@yield('descripcion', 'Accede gratis a cursos de Udemy, Coursera, Microsoft, Oracle y más. Aprende programación, diseño, marketing y obtén certificados gratuitos.')">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Configuración de colores: Azul tipo Coursera --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Azul principal (tipo Coursera)
                        primary: {
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb', // Azul principal
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    {{-- Google AdSense - Activar cuando tengas aprobación --}}
    {{-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-TU_ID" crossorigin="anonymous"></script> --}}

    @yield('extra-head')

    <style>
        /* Animación suave para transiciones */
        * { transition-property: color, background-color, border-color, box-shadow;
            transition-duration: 150ms; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    {{-- ═══════════════════════════════════════════════════════════
         NAVBAR - Estilo Coursera (blanco con borde inferior)
         ═══════════════════════════════════════════════════════════ --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex items-center justify-between">

                {{-- Logo --}}
                <a href="{{ route('cursos.index') }}"
                   class="flex items-center gap-2 hover:opacity-80 transition">
                    <div class="bg-primary-600 text-white font-bold text-lg px-3 py-1 rounded-lg">
                        MC
                    </div>
                    <span class="font-bold text-xl text-gray-800 hidden sm:block">
                        MiCursitoPe
                    </span>
                </a>

                {{-- Menú de navegación --}}
                <div class="flex items-center gap-1 md:gap-4">

                    {{-- Link: Cursos Gratis --}}
                    <a href="{{ route('cursos.index') }}"
                       class="px-3 py-2 rounded-lg text-gray-600 hover:text-primary-600
                              hover:bg-primary-50 font-medium text-sm transition">
                        📚 Cursos Gratis
                    </a>

                    {{-- Link: Certificaciones (con punto rojo parpadeante) --}}
                    <a href="{{ route('prestigio.index') }}"
                       class="flex items-center gap-1.5 px-3 py-2 rounded-lg
                              text-gray-600 hover:text-primary-600
                              hover:bg-primary-50 font-medium text-sm transition">
                        <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                        Certificaciones
                    </a>

                </div>
            </div>
        </div>
    </nav>

    {{-- ═══════════════════════════════════════════════════════════
         CONTENIDO PRINCIPAL
         ═══════════════════════════════════════════════════════════ --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════════════════════════
         FOOTER - Estilo Coursera oscuro
         ═══════════════════════════════════════════════════════════ --}}
    <footer class="bg-gray-900 text-gray-300 mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">

                {{-- Columna 1: Logo y descripción --}}
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="bg-primary-600 text-white font-bold px-3 py-1 rounded-lg">MC</div>
                        <span class="font-bold text-white text-xl">MiCursitoPe</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-xs">
                        Plataforma peruana que reúne los mejores cursos gratuitos
                        de Udemy, Coursera, Microsoft, Oracle y más en un solo lugar.
                        Aprende gratis y crece profesionalmente.
                    </p>
                </div>

                {{-- Columna 2: Explorar --}}
                <div>
                    <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wide">
                        Explorar
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a href="{{ route('cursos.index') }}"
                               class="text-gray-400 hover:text-white transition">
                                Todos los cursos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('prestigio.index') }}"
                               class="text-gray-400 hover:text-white transition">
                                Certificaciones de prestigio
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Columna 3: Plataformas --}}
                <div>
                    <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wide">
                        Plataformas
                    </h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Udemy</li>
                        <li>Coursera</li>
                        <li>Microsoft Learn</li>
                        <li>Oracle Academy</li>
                        <li>Google Skillshop</li>
                    </ul>
                </div>

            </div>

            {{-- Línea inferior --}}
            <div class="border-t border-gray-700 pt-6 text-center text-sm text-gray-500">
                <p>
                    &copy; {{ date('Y') }} MiCursitoPe &mdash; Peru.
                    Todos los derechos reservados.
                </p>
                <p class="mt-1 text-xs">
                    Los cursos son ofrecidos por plataformas externas.
                    Somos un directorio de referencia educativa.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
