<?php

namespace App\Filament\Resources;

// Páginas del panel admin
use App\Filament\Resources\CursoPrestigioResource\Pages;

// Modelo
use App\Models\CursoPrestigio;

// Componentes de formulario
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;

// Section viene de Schemas en Filament v5
use Filament\Schemas\Components\Section;

// Clase base Resource y Schema
use Filament\Resources\Resource;
use Filament\Schemas\Schema;

// Tablas
use Filament\Tables;
use Filament\Tables\Table;

// Acciones
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

/**
 * RESOURCE: CursoPrestigioResource
 *
 * Panel admin para gestionar certificaciones de empresas grandes
 * como Microsoft, Oracle, Google, IBM, etc.
 * Aparecen en la sección "Certificaciones" del sitio.
 */
class CursoPrestigioResource extends Resource
{
    protected static ?string $model = CursoPrestigio::class;
    protected static ?string $label = 'Certificación';
    protected static ?string $pluralLabel = 'Certificaciones de Prestigio';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ── SECCIÓN 1: Información ───────────────────────────────
                Section::make('Información de la Certificación')
                    ->schema([

                        // Título
                        TextInput::make('titulo')
                            ->required()
                            ->maxLength(200)
                            ->label('Título')
                            ->placeholder('Ej: Microsoft Azure Fundamentals AZ-900')
                            ->columnSpanFull(),

                        // Descripción
                        Textarea::make('descripcion')
                            ->required()
                            ->maxLength(500)
                            ->rows(4)
                            ->label('Descripción')
                            ->hint('Describe qué aprenderá el usuario. Importante para SEO.')
                            ->columnSpanFull(),

                        // Empresa
                        Select::make('empresa')
                            ->required()
                            ->options([
                                'Microsoft'  => 'Microsoft',
                                'Oracle'     => 'Oracle',
                                'Google'     => 'Google',
                                'IBM'        => 'IBM',
                                'AWS'        => 'Amazon Web Services',
                                'Cisco'      => 'Cisco',
                                'Meta'       => 'Meta',
                                'SAP'        => 'SAP',
                                'Salesforce' => 'Salesforce',
                                'Adobe'      => 'Adobe',
                                'Otro'       => 'Otro',
                            ])
                            ->label('Empresa'),

                        // Categoría
                        Select::make('categoria')
                            ->required()
                            ->options([
                                'Cloud Computing'          => 'Cloud Computing',
                                'Ciberseguridad'           => 'Ciberseguridad',
                                'Inteligencia Artificial'  => 'Inteligencia Artificial',
                                'Base de Datos'            => 'Base de Datos',
                                'Desarrollo'               => 'Desarrollo',
                                'Redes'                    => 'Redes',
                                'Marketing Digital'        => 'Marketing Digital',
                                'Otro'                     => 'Otro',
                            ])
                            ->label('Categoría'),

                    ])->columns(2),

                // ── SECCIÓN 2: Enlace e imagen ───────────────────────────
                Section::make('Enlace e Imagen')
                    ->schema([

                        // URL de la certificación
                        TextInput::make('enlace_externo')
                            ->required()
                            ->url()
                            ->maxLength(500)
                            ->label('Enlace a la certificación')
                            ->placeholder('https://learn.microsoft.com/...')
                            ->columnSpanFull(),

                        // Imagen de portada
                        FileUpload::make('imagen')
                            ->image()
                            ->maxSize(2048)
                            ->label('Imagen de portada')
                            ->directory('prestigio')
                            ->columnSpanFull(),

                    ]),

                // ── SECCIÓN 3: Disponibilidad ────────────────────────────
                Section::make('Disponibilidad')
                    ->description('Define hasta cuándo estará disponible. Dejar vacío = sin límite.')
                    ->schema([

                        // Fecha límite (tipo noticiero)
                        DateTimePicker::make('disponible_hasta')
                            ->label('Disponible hasta')
                            ->nullable()
                            ->columnSpanFull(),

                        // Si está activo
                        Toggle::make('activo')
                            ->default(true)
                            ->label('Activo y visible en el sitio'),

                        // Orden
                        TextInput::make('orden')
                            ->numeric()
                            ->default(0)
                            ->label('Orden de aparición'),

                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->size(50),

                Tables\Columns\TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('empresa')
                    ->label('Empresa')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('categoria')
                    ->label('Categoría')
                    ->sortable(),

                // Fecha límite (muestra "Sin límite" si es NULL)
                Tables\Columns\TextColumn::make('disponible_hasta')
                    ->label('Disponible hasta')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->placeholder('Sin límite'),

                Tables\Columns\IconColumn::make('activo')
                    ->label('Activo')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('empresa')
                    ->label('Filtrar por Empresa'),
                Tables\Filters\SelectFilter::make('categoria')
                    ->label('Filtrar por Categoría'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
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
            'index'  => Pages\ListCursoPrestigios::route('/'),
            'create' => Pages\CreateCursoPrestigio::route('/create'),
            'edit'   => Pages\EditCursoPrestigio::route('/{record}/edit'),
        ];
    }
}
