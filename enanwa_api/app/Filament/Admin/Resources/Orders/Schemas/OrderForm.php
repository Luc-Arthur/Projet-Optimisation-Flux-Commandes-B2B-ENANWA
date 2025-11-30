<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Client'),
                TextInput::make('total_amount')
                    ->numeric()
                    ->prefix('€')
                    ->disabled()
                    ->dehydrated(false)
                    ->label('Montant total'),
                Select::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'processing' => 'En traitement',
                        'shipped' => 'Expédié',
                        'delivered' => 'Livré',
                        'cancelled' => 'Annulé',
                    ])
                    ->required()
                    ->default('pending')
                    ->label('Statut'),
                Textarea::make('shipping_address')
                    ->columnSpanFull()
                    ->label('Adresse de livraison'),
            ]);
    }
}
