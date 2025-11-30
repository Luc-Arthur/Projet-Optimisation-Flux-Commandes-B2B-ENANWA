<?php

namespace App\Filament\Admin\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('N° Commande')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->money('EUR')
                    ->label('Montant total')
                    ->sortable(),
                SelectColumn::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'processing' => 'En traitement',
                        'shipped' => 'Expédié',
                        'delivered' => 'Livré',
                        'cancelled' => 'Annulé',
                    ])
                    ->label('Statut'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Date de création')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
