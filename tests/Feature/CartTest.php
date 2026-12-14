<?php

namespace Tests\Feature;

use Tests\TestCase;

class CartTest extends TestCase
{
    public function test_packages_page_lists_the_three_boxes(): void
    {
        $this->get(route('packages.index'))
            ->assertOk()
            ->assertSee('Standard package')
            ->assertSee('Family package')
            ->assertSee('Maxi package')
            ->assertSee('950 RSD')
            ->assertSee('1.800 RSD')
            ->assertSee('3.400 RSD')
            ->assertSee('Free delivery in Novi Sad and the surrounding area.');
    }

    public function test_choosing_a_package_opens_the_cart(): void
    {
        $this->post(route('cart.store'), ['package' => 'family-nest'])
            ->assertRedirect(route('cart.show'));

        $this->get(route('cart.show'))
            ->assertOk()
            ->assertSee('Family package')
            ->assertSee('1.800 RSD')
            ->assertSee('Free delivery in Novi Sad and the surrounding area.');
    }

    public function test_an_unknown_package_is_rejected(): void
    {
        $this->from(route('packages.index'))
            ->post(route('cart.store'), ['package' => 'nope'])
            ->assertRedirect(route('packages.index'))
            ->assertSessionHasErrors('package');
    }

    public function test_quantity_can_be_changed_and_the_line_removed(): void
    {
        $this->post(route('cart.store'), ['package' => 'dawn-basket']);

        $this->patch(route('cart.update', 'dawn-basket'), ['quantity' => 3])
            ->assertRedirect(route('cart.show'));

        $this->get(route('cart.show'))->assertSee('2.850 RSD');

        $this->delete(route('cart.destroy', 'dawn-basket'))
            ->assertRedirect(route('cart.show'));

        $this->get(route('cart.show'))->assertSee('Your cart is empty.');
    }
}
