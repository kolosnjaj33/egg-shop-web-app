<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_cart_can_be_sent_as_a_one_off_order(): void
    {
        $this->post(route('cart.store'), ['package' => 'dawn-basket']);
        $this->patch(route('cart.update', 'dawn-basket'), ['quantity' => 2]);

        $response = $this->post(route('orders.store'), [
            'customer_name' => 'Ana Petrovic',
            'phone' => '061000000',
            'address' => 'Bulevar oslobodjenja 1, Novi Sad',
            'note' => 'Leave it at the door.',
            'payment_method' => 'cash_on_delivery',
        ]);

        $order = Order::query()->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(1900, $order->total);
        $this->assertSame(2, $order->items()->first()->quantity);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->reference)
            ->assertSee('Ana Petrovic')
            ->assertSee('1.900 RSD')
            ->assertSee('Pay the courier when the eggs arrive.');

        $this->get(route('cart.show'))->assertSee('Your cart is empty.');
    }

    public function test_an_order_requires_a_phone_and_an_address(): void
    {
        $this->post(route('cart.store'), ['package' => 'family-nest']);

        $this->from(route('cart.show'))
            ->post(route('orders.store'), [
                'customer_name' => 'Ana Petrovic',
                'phone' => '',
                'address' => '',
                'payment_method' => 'confirm_first',
            ])
            ->assertRedirect(route('cart.show'))
            ->assertSessionHasErrors(['phone', 'address']);

        $this->assertSame(0, Order::query()->count());
    }
}
