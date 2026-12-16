<?php

namespace App\Filament\Widgets;

use App\Catalog\EggPackageCatalog;
use App\Models\Order;
use App\Models\User;
use App\Support\ShopText;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -4;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $monthOrders = Order::query()->where('created_at', '>=', now()->startOfMonth());

        return [
            Stat::make(ShopText::get('Orders today'), Order::query()->whereDate('created_at', today())->count()),
            Stat::make(ShopText::get('Orders this month'), (clone $monthOrders)->count()),
            Stat::make(ShopText::get('Total this month'), EggPackageCatalog::money((int) (clone $monthOrders)->sum('total'))),
            Stat::make(ShopText::get('New accounts this month'), User::query()->where('created_at', '>=', now()->startOfMonth())->count()),
        ];
    }
}
