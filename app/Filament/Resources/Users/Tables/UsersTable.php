<?php

namespace App\Filament\Resources\Users\Tables;

use App\Support\ShopText;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label(ShopText::get('First name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('last_name')
                    ->label(ShopText::get('Last name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label(ShopText::get('Email'))
                    ->searchable(),
                TextColumn::make('phone')
                    ->label(ShopText::get('Phone'))
                    ->searchable(),
                TextColumn::make('delivery_address')
                    ->label(ShopText::get('Delivery address'))
                    ->searchable(),
            ])
            ->defaultSort('first_name')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
