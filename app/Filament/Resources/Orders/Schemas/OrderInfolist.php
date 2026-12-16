<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Catalog\EggPackageCatalog;
use App\Models\Order;
use App\Support\ShopText;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextEntry::make('reference')
                            ->label(ShopText::get('Order number')),
                        TextEntry::make('created_at')
                            ->label(ShopText::get('Date'))
                            ->dateTime('d.m.Y. H:i'),
                        TextEntry::make('status')
                            ->label(ShopText::get('Status'))
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ShopText::get(Order::statusLabels()[$state] ?? $state)),
                        TextEntry::make('payment_method')
                            ->label(ShopText::get('Payment'))
                            ->formatStateUsing(fn (string $state): string => ShopText::get(match ($state) {
                                'cash_on_delivery' => 'Pay the courier when the eggs arrive.',
                                default => 'We will call you to confirm this order.',
                            })),
                        TextEntry::make('customer_name')
                            ->label(ShopText::get('Name')),
                        TextEntry::make('phone')
                            ->label(ShopText::get('Phone')),
                        TextEntry::make('address')
                            ->label(ShopText::get('Address'))
                            ->columnSpanFull(),
                        TextEntry::make('note')
                            ->label(ShopText::get('Note'))
                            ->placeholder('—')
                            ->columnSpanFull(),
                        TextEntry::make('total')
                            ->label(ShopText::get('Total'))
                            ->formatStateUsing(fn (int $state): string => EggPackageCatalog::money($state)),
                    ])
                    ->columns(2),
                RepeatableEntry::make('items')
                    ->label(ShopText::get('Boxes'))
                    ->schema([
                        TextEntry::make('package_name')
                            ->label(ShopText::get('Package'))
                            ->formatStateUsing(fn (string $state): string => ShopText::get($state)),
                        TextEntry::make('eggs')
                            ->label(ShopText::get('Eggs'))
                            ->formatStateUsing(fn (int $state): string => trans(':count eggs', ['count' => $state], app()->getLocale() === 'en' ? 'en' : 'sr')),
                        TextEntry::make('quantity')
                            ->label(ShopText::get('Quantity')),
                        TextEntry::make('line_total')
                            ->label(ShopText::get('Total'))
                            ->formatStateUsing(fn (int $state): string => EggPackageCatalog::money($state)),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}
