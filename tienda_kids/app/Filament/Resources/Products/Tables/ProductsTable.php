<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('primaryImage.path')
                    ->label('Foto')
                    ->square()
                    ->size(50),
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Categoria')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Prezzo')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Giacenza')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match (true) {
                        (int)$state <= 0 => 'danger',
                        (int)$state <= 10 => 'warning',
                        default => 'success',
                    }),
                IconColumn::make('is_featured')
                    ->label('Evidenza')
                    ->boolean(),
                IconColumn::make('is_new')
                    ->label('Nuovo')
                    ->boolean(),
                IconColumn::make('is_customizable')
                    ->label('Personalizzabile')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Attivo')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Categoria')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_featured')
                    ->label('In Evidenza'),
                TernaryFilter::make('is_new')
                    ->label('Nuovo'),
                TernaryFilter::make('is_customizable')
                    ->label('Personalizzabile'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
