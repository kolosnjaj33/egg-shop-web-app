<?php

namespace App\Cart;

use App\Catalog\EggPackageCatalog;

class SessionCart
{
    private const SESSION_KEY = 'cart';

    /**
     * @return list<array{package: array{id: string, name: string, summary: string, eggs: int, price: int}, quantity: int, line_total: int}>
     */
    public function lines(): array
    {
        $lines = [];

        foreach ($this->quantities() as $id => $quantity) {
            $package = EggPackageCatalog::find($id);

            if ($package === null || $quantity < 1) {
                continue;
            }

            $lines[] = [
                'package' => $package,
                'quantity' => $quantity,
                'line_total' => $package['price'] * $quantity,
            ];
        }

        return $lines;
    }

    public function count(): int
    {
        return array_sum(array_column($this->lines(), 'quantity'));
    }

    public function total(): int
    {
        return array_sum(array_column($this->lines(), 'line_total'));
    }

    public function add(string $id): void
    {
        $quantities = $this->quantities();
        $quantities[$id] = ($quantities[$id] ?? 0) + 1;

        session([self::SESSION_KEY => $quantities]);
    }

    public function update(string $id, int $quantity): void
    {
        $quantities = $this->quantities();

        if ($quantity < 1) {
            unset($quantities[$id]);
        } else {
            $quantities[$id] = $quantity;
        }

        session([self::SESSION_KEY => $quantities]);
    }

    public function remove(string $id): void
    {
        $quantities = $this->quantities();
        unset($quantities[$id]);

        session([self::SESSION_KEY => $quantities]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return array<string, int>
     */
    private function quantities(): array
    {
        $stored = session(self::SESSION_KEY, []);

        if (! is_array($stored)) {
            return [];
        }

        $quantities = [];

        foreach ($stored as $id => $quantity) {
            if (is_string($id) && is_numeric($quantity)) {
                $quantities[$id] = (int) $quantity;
            }
        }

        return $quantities;
    }
}
