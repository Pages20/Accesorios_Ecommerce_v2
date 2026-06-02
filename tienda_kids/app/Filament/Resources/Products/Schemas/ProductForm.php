<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Categoria')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(string $operation, $state, callable $set) => $operation === 'create' ? $set('slug', str($state)->slug()) : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->label('Descrizione')
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Prezzo')
                    ->required()
                    ->numeric()
                    ->prefix('€'),
                TextInput::make('compare_price')
                    ->label('Prezzo Confronto')
                    ->numeric()
                    ->prefix('€'),
                TextInput::make('stock')
                    ->label('Giacenza')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('sku')
                    ->label('SKU')
                    ->unique(ignoreRecord: true),
                Repeater::make('images')
                    ->label('Immagini Prodotto')
                    ->relationship('images')
                    ->schema([
                        FileUpload::make('path')
                            ->label('Immagine')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->required()
                            ->maxSize(3072)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth(800)
                            ->imageResizeTargetHeight(800),
                        TextInput::make('sort_order')
                            ->label('Ordine')
                            ->numeric()
                            ->default(0),
                    ])->columns(2)
                    ->orderColumn('sort_order')
                    ->collapsible()
                    ->defaultItems(1),
                Repeater::make('modelPhotos')
                    ->label('Foto Modella (bambina che usa il prodotto)')
                    ->relationship('modelPhotos')
                    ->schema([
                        FileUpload::make('path')
                            ->label('Foto')
                            ->image()
                            ->disk('public')
                            ->directory('model-photos')
                            ->required()
                            ->maxSize(3072)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth(600)
                            ->imageResizeTargetHeight(800),
                        TextInput::make('model_name')
                            ->label('Nome Modella'),
                        TextInput::make('description')
                            ->label('Descrizione'),
                        TextInput::make('sort_order')
                            ->label('Ordine')
                            ->numeric()
                            ->default(0),
                    ])->columns(2)
                    ->orderColumn('sort_order')
                    ->collapsible(),
                Repeater::make('variants')
                    ->label('Varianti (Colore + Materiale + Immagine)')
                    ->relationship('variants')
                    ->schema([
                        TextInput::make('color')
                            ->label('Colore')
                            ->required()
                            ->placeholder('Rosa, Verde, Morado'),
                        TextInput::make('color_hex')
                            ->label('Codice Colore (HEX)')
                            ->default('#ff4d7a')
                            ->placeholder('#ff4d7a'),
                        TextInput::make('style')
                            ->label('Materiale')
                            ->required()
                            ->placeholder('Raso, Tessuto, Metallico...'),
                        FileUpload::make('product_image')
                            ->label('Immagine Prodotto (questo colore)')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->nullable()
                            ->maxSize(3072)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth(800)
                            ->imageResizeTargetHeight(800),
                        FileUpload::make('model_photo')
                            ->label('Foto Modella (questo colore)')
                            ->image()
                            ->disk('public')
                            ->directory('model-photos')
                            ->nullable()
                            ->maxSize(3072)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth(600)
                            ->imageResizeTargetHeight(800),
                        TextInput::make('stock')
                            ->label('Giacenza')
                            ->numeric()
                            ->default(0),
                        TextInput::make('price_extra')
                            ->label('Costo Extra')
                            ->numeric()
                            ->prefix('€')
                            ->default(0),
                        Toggle::make('is_default')
                            ->label('Predefinito'),
                    ])->columns(3)
                    ->collapsible(),
                Toggle::make('is_customizable')
                    ->label('Prodotto Personalizzabile'),
                Repeater::make('customizations')
                    ->label('Opzioni di Personalizzazione')
                    ->relationship('customizations')
                    ->schema([
                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'text' => 'Testo/Lettere',
                                'color' => 'Colore',
                                'select' => 'Selezione',
                            ])
                            ->required(),
                        TextInput::make('label')
                            ->label('Etichetta')
                            ->required(),
                        Textarea::make('options')
                            ->label('Opzioni')
                            ->helperText('Per tipo select, separa con virgole'),
                        TextInput::make('price_extra')
                            ->label('Costo Extra')
                            ->numeric()
                            ->prefix('€')
                            ->default(0),
                        Toggle::make('is_required')
                            ->label('Obbligatorio'),
                    ])->columns(2)
                    ->collapsible(),
                Toggle::make('is_featured')
                    ->label('In Evidenza'),
                Toggle::make('is_new')
                    ->label('Nuovo'),
                Toggle::make('is_active')
                    ->label('Attivo')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Ordine')
                    ->numeric()
                    ->default(0),
            ])->columns(2);
    }
}
