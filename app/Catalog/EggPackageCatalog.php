<?php

namespace App\Catalog;

class EggPackageCatalog
{
    /**
     * One-off egg boxes sold with free delivery inside Novi Sad.
     *
     * @return list<array{id: string, name: string, summary: string, eggs: int, price: int}>
     */
    public static function all(): array
    {
        return [
            [
                'id' => 'dawn-basket',
                'name' => 'Dawn Basket',
                'summary' => 'A carton for quiet mornings.',
                'eggs' => 30,
                'price' => 950,
            ],
            [
                'id' => 'family-nest',
                'name' => 'Family Nest',
                'summary' => 'Two cartons for a busy table.',
                'eggs' => 60,
                'price' => 1800,
            ],
            [
                'id' => 'farmhouse-larder',
                'name' => 'Farmhouse Larder',
                'summary' => 'Three cartons when the house is full.',
                'eggs' => 90,
                'price' => 3400,
            ],
        ];
    }

    /**
     * @return array{id: string, name: string, summary: string, eggs: int, price: int}|null
     */
    public static function find(string $id): ?array
    {
        foreach (self::all() as $package) {
            if ($package['id'] === $id) {
                return $package;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function ids(): array
    {
        return array_column(self::all(), 'id');
    }

    public static function money(int $amount): string
    {
        return number_format($amount, 0, ',', '.').' '.__('RSD');
    }
}
