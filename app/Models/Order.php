<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'reference',
    'customer_name',
    'phone',
    'address',
    'note',
    'payment_method',
    'total',
    'status',
])]
class Order extends Model
{
    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            'received' => 'Received',
            'agreed' => 'Agreed',
            'on_the_way' => 'On the way',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];
    }
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total' => 'integer',
        ];
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }
}
