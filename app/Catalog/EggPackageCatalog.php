<?php

namespace App\Catalog;

class EggPackageCatalog
{
    /**
     * One-off egg boxes. Delivery is free in Novi Sad and the surrounding area.
     *
     * @return list<array{id: string, name: string, summary: string, eggs: int, price: int}>
     */
    public static function all(): array
    {
        return [
            [
                'id' => 'dawn-basket',
                'name' => 'Standard package',
                'summary' => 'Fresh eggs for every day.',
                'eggs' => 30,
                'price' => 950,
            ],
            [
                'id' => 'family-nest',
                'name' => 'Family package',
                'summary' => 'More farm quality for the whole family.',
                'eggs' => 60,
                'price' => 1800,
            ],
            [
                'id' => 'farmhouse-larder',
                'name' => 'Maxi package',
                'summary' => 'The best choice for big households and full fridges.',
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
        $locale = app()->getLocale() === 'en' ? 'en' : 'sr';

        return number_format($amount, 0, ',', '.').' '.trans('RSD', [], $locale);
    }
}
