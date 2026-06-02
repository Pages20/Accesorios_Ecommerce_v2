<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Numero Ordine')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('user_id')
                    ->label('Utente')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->nullable(),
                TextInput::make('customer_name')
                    ->label('Nome Cliente')
                    ->required(),
                TextInput::make('customer_email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('customer_phone')
                    ->label('Telefono')
                    ->tel(),
                Textarea::make('shipping_address')
                    ->label('Indirizzo')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('shipping_city')
                    ->label('Città')
                    ->required(),
                TextInput::make('shipping_postal_code')
                    ->label('CAP')
                    ->required(),
                TextInput::make('shipping_country')
                    ->label('Paese')
                    ->default('IT'),
                Select::make('payment_method')
                    ->label('Metodo di Pagamento')
                    ->options([
                        'stripe' => 'Carta (Stripe)',
                        'paypal' => 'PayPal',
                        'bank_transfer' => 'Bonifico Bancario',
                    ])
                    ->default('stripe'),
                Select::make('payment_status')
                    ->label('Stato Pagamento')
                    ->options([
                        'pending' => 'In Attesa',
                        'paid' => 'Pagato',
                        'failed' => 'Fallito',
                        'refunded' => 'Rimborsato',
                    ])
                    ->default('pending'),
                Select::make('status')
                    ->label('Stato Ordine')
                    ->options([
                        'pending' => 'In Attesa',
                        'processing' => 'In Lavorazione',
                        'shipped' => 'Spedito',
                        'delivered' => 'Consegnato',
                        'cancelled' => 'Annullato',
                    ])
                    ->default('pending'),
                DateTimePicker::make('paid_at')
                    ->label('Data Pagamento'),
                TextInput::make('subtotal')
                    ->label('Subtotale')
                    ->numeric()
                    ->prefix('€'),
                TextInput::make('shipping_cost')
                    ->label('Spedizione')
                    ->numeric()
                    ->prefix('€')
                    ->default(0),
                TextInput::make('tax')
                    ->label('IVA')
                    ->numeric()
                    ->prefix('€')
                    ->default(0),
                TextInput::make('total')
                    ->label('Totale')
                    ->numeric()
                    ->prefix('€'),
                Textarea::make('notes')
                    ->label('Note')
                    ->columnSpanFull(),
            ])->columns(2);
    }
}
