<?php

namespace App\Filament\Resources;

// Páginas del panel admin
use App\Filament\Resources\Cursos\Pages;

// Modelo
use App\Models\Curso;

// Componentes de formulario (campos como TextInput, Select, etc.)
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;

// Section viene de Schemas en Filament v5 (no de Forms)
use Filament\Schemas\Components\Section;

// Clase base Resource
use Filament\Resources\Resource;

// Schema (reemplaza a Form en Filament v5)
use Filament\Schemas\Schema;

// Tablas
use Filament\Tables;
use Filament\Tables\Table;

// Acciones
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class CursoResource extends Resource
{
    // Modelo que gestiona este resource
    protected static ?string $model = Curso::class;

    // Etiquetas en español
    protected static ?string $label = 'Curso';
    protected static ?string $pluralLabel = 'Cursos';

    /**
     * FORMULARIO para crear y editar cursos
     * Se muestra en /admin/cursos/create y /admin/cursos/{id}/edit
     */
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ── SECCIÓN 1: Información básica ────────────────────────
                Section::make('Información básica')
                    ->schema([

                        // Título del curso
                        TextInput::make('titulo')
                            ->required()
                            ->maxLength(200)
                            ->label('Título del curso')
                            ->placeholder('Ej: Python para Principiantes')
                            ->columnSpanFull(),

                        // Descripción (texto largo)
                        // IMPORTANTE: Google AdSense pide contenido de calidad
                        // Esta descripción ayuda al SEO y a que AdSense apruebe el sitio
                        Textarea::make('descripcion')
                            ->required()
                            ->maxLength(500)
                            ->rows(4)
                            ->label('Descripción del curso')
                            ->hint('Mínimo 100 caracteres. Importante para SEO y AdSense.')
                            ->placeholder('Describe qué aprenderá el usuario: temas, habilidades, proyectos...')
                            ->columnSpanFull(),
                        // Contenido completo (para AdSense y SEO)
                        Textarea::make('contenido_completo')
                            ->maxLength(5000)
                            ->rows(8)
                            ->label('Contenido completo del curso')
                            ->hint('Pega aquí el texto completo de Udemy/Coursera. Mínimo 300 palabras.')
                            ->placeholder('Describe detalladamente el curso: temas, módulos, proyectos...')
                            ->columnSpanFull(),

                        // Lo que aprenderá el usuario
                        Textarea::make('lo_que_aprenderas')
                            ->maxLength(2000)
                            ->rows(5)
                            ->label('¿Qué aprenderás?')
                            ->hint('Una habilidad por línea.')
                            ->placeholder("Crear aplicaciones con Python\nTrabajar con bases de datos...")
                            ->columnSpanFull(),

                        // Requisitos previos
                        Textarea::make('requisitos')
                            ->maxLength(1000)
                            ->rows(3)
                            ->label('Requisitos previos')
                            ->placeholder("Computadora con internet\nNo se requiere experiencia previa...")
                            ->columnSpanFull(),

                        // A quién va dirigido
                        Textarea::make('para_quien_es')
                            ->maxLength(1000)
                            ->rows(3)
                            ->label('¿Para quién es este curso?')
                            ->placeholder("Principiantes sin experiencia\nProgramadores que quieren aprender Python...")
                            ->columnSpanFull(),

                        // Instructor del curso
                        TextInput::make('instructor')
                            ->maxLength(100)
                            ->label('Instructor (opcional)')
                            ->placeholder('Ej: John Smith'),

                        // Plataforma donde está el curso
                        Select::make('plataforma')
                            ->required()
                            ->options([
                                'Udemy'              => 'Udemy',
                                'Coursera'           => 'Coursera',
                                'edX'                => 'edX',
                                'Skillshare'         => 'Skillshare',
                                'Platzi'             => 'Platzi',
                                'MIT OpenCourseWare' => 'MIT OpenCourseWare',
                                'Khan Academy'       => 'Khan Academy',
                                'Codecademy'         => 'Codecademy',
                                'FreeCodeCamp'       => 'FreeCodeCamp',
                                'YouTube'            => 'YouTube',
                                'Otro'               => 'Otro',
                            ])
                            ->label('Plataforma'),

                    ])->columns(2),

                // ── SECCIÓN 2: Detalles del curso ────────────────────────
                Section::make('Detalles')
                    ->schema([

                        // Categoría
                        Select::make('categoria')
                            ->required()
                            ->options([
                                'Programacion'   => 'Programación',
                                'Desarrollo Web' => 'Desarrollo Web',
                                'Diseno'         => 'Diseño',
                                'Marketing'      => 'Marketing',
                                'Negocios'       => 'Negocios',
                                'Data Science'   => 'Data Science',
                                'Idiomas'        => 'Idiomas',
                                'Fotografia'     => 'Fotografía',
                                'Video'          => 'Video',
                                'Musica'         => 'Música',
                                'Otro'           => 'Otro',
                            ])
                            ->label('Categoría'),

                        // Nivel de dificultad
                        Select::make('nivel')
                            ->required()
                            ->options([
                                'Principiante' => 'Principiante',
                                'Intermedio'   => 'Intermedio',
                                'Avanzado'     => 'Avanzado',
                            ])
                            ->label('Nivel'),

                        // Idioma del curso (texto libre)
                        TextInput::make('idioma')
                            ->default('Español')
                            ->maxLength(50)
                            ->label('Idioma')
                            ->placeholder('Ej: Español, Inglés, Portugués...'),

                        // Duración en horas
                        TextInput::make('horas_aproximadas')
                            ->numeric()
                            ->default(0)
                            ->label('Duración (horas)'),

                        // Si tiene certificado
                        Toggle::make('tiene_certificado')
                            ->default(true)
                            ->label('¿Tiene certificado?'),

                    ])->columns(2),

                // ── SECCIÓN 3: Enlace e imagen ───────────────────────────
                Section::make('Enlace e Imagen')
                    ->schema([

                        // URL del curso (Udemy, Coursera, etc.)
                        TextInput::make('enlace_externo')
                            ->required()
                            ->url()
                            ->maxLength(500)
                            ->label('Enlace al curso')
                            ->placeholder('https://udemy.com/course/...')
                            ->columnSpanFull(),

                        // Imagen de portada
                        FileUpload::make('imagen')
                            ->image()
                            ->maxSize(2048)
                            ->label('Imagen de portada (recomendado 800x450px)')
                            ->directory('cursos')
                            ->columnSpanFull(),

                    ]),

                // ── SECCIÓN 4: Configuración ─────────────────────────────
                Section::make('Configuración')
                    ->schema([

                        // Si el curso se muestra en el sitio
                        Toggle::make('activo')
                            ->default(true)
                            ->label('Curso activo (visible en el sitio)'),

                        // Orden de aparición en el catálogo
                        TextInput::make('orden')
                            ->numeric()
                            ->default(0)
                            ->label('Orden de aparición (0 = primero)'),

                    ])->columns(2),
            ]);
    }

    /**
     * TABLA de listado en el panel admin
     * Se muestra en /admin/cursos
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Miniatura de la imagen
                Tables\Columns\ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->size(50),

                // Título (con búsqueda)
                Tables\Columns\TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                // Plataforma con badge de color
                Tables\Columns\TextColumn::make('plataforma')
                    ->label('Plataforma')
                    ->badge()
                    ->sortable(),

                // Categoría
                Tables\Columns\TextColumn::make('categoria')
                    ->label('Categoría')
                    ->sortable(),

                // Nivel
                Tables\Columns\TextColumn::make('nivel')
                    ->label('Nivel')
                    ->sortable(),

                // Si tiene certificado (ícono)
                Tables\Columns\IconColumn::make('tiene_certificado')
                    ->label('Certificado')
                    ->boolean(),

                // Si está activo (ícono)
                Tables\Columns\IconColumn::make('activo')
                    ->label('Activo')
                    ->boolean(),
            ])

            // Filtros
            ->filters([
                Tables\Filters\SelectFilter::make('plataforma')
                    ->label('Filtrar por Plataforma'),
                Tables\Filters\SelectFilter::make('categoria')
                    ->label('Filtrar por Categoría'),
                Tables\Filters\SelectFilter::make('nivel')
                    ->label('Filtrar por Nivel'),
            ])

            // Acciones por fila
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])

            // Acciones masivas
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->defaultSort('orden', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCursos::route('/'),
            'create' => Pages\CreateCurso::route('/create'),
            'edit'   => Pages\EditCurso::route('/{record}/edit'),
        ];
    }
}
