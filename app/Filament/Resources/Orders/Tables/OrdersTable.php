<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Catalog\EggPackageCatalog;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Support\ShopText;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label(ShopText::get('Order number'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label(ShopText::get('Date'))
                    ->dateTime('d.m.Y.')
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label(ShopText::get('Name'))
                    ->searchable(),
                TextColumn::make('phone')
                    ->label(ShopText::get('Phone'))
                    ->searchable(),
                TextColumn::make('address')
                    ->label(ShopText::get('Address'))
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('total')
                    ->label(ShopText::get('Total'))
                    ->formatStateUsing(fn (int $state): string => EggPackageCatalog::money($state)),
                TextColumn::make('status')
                    ->label(ShopText::get('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ShopText::get(Order::statusLabels()[$state] ?? $state))
                    ->color(fn (string $state): string => match ($state) {
                        'agreed' => 'warning',
                        'on_the_way' => 'info',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label(ShopText::get('Status'))
                    ->options(collect(Order::statusLabels())->map(fn (string $label): string => ShopText::get($label))->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                OrderResource::changeStatusAction(),
            ]);
    }
}
