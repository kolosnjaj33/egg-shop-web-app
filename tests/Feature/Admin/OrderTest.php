<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Widgets\ShopOverview;
use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_a_guest_cannot_open_orders(): void
    {
        $this->get('/admin/orders')
            ->assertRedirect('/admin/login');
    }

    public function test_the_admin_can_open_an_order_and_change_its_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $order = Order::query()->create([
            'reference' => 'ABCD1234',
            'customer_name' => 'Mila Jovanovic',
            'phone' => '0611111111',
            'address' => 'Dunavska 2',
            'note' => 'Kod kapije',
            'payment_method' => 'cash_on_delivery',
            'total' => 950,
            'status' => 'received',
        ]);

        $order->items()->create([
            'package_id' => 'dawn-basket',
            'package_name' => 'Standard package',
            'eggs' => 30,
            'quantity' => 1,
            'unit_price' => 950,
            'line_total' => 950,
        ]);

        $this->actingAs($admin);

        Livewire::test(ListOrders::class)
            ->assertCanSeeTableRecords([$order])
            ->assertSee('ABCD1234')
            ->assertSee('Mila Jovanovic');

        Livewire::test(ViewOrder::class, ['record' => $order->reference])
            ->assertSee('Dunavska 2')
            ->assertSee('Kod kapije')
            ->assertSee('Standard package')
            ->callAction('changeStatus', data: [
                'status' => 'delivered',
            ]);

        $this->assertSame('delivered', $order->refresh()->status);
    }

    public function test_the_dashboard_counts_this_month(): void
    {
        User::factory()->create([
            'is_admin' => true,
            'created_at' => now()->subMonths(2),
        ]);
        User::factory()->create();

        Order::query()->create([
            'reference' => 'TODAY001',
            'customer_name' => 'Today',
            'phone' => '0610000001',
            'address' => 'Ulica 1',
            'payment_method' => 'cash_on_delivery',
            'total' => 950,
            'status' => 'received',
        ]);

        $older = Order::query()->create([
            'reference' => 'OLDER001',
            'customer_name' => 'Older',
            'phone' => '0610000002',
            'address' => 'Ulica 2',
            'payment_method' => 'confirm_first',
            'total' => 1800,
            'status' => 'received',
        ]);
        $older->forceFill(['created_at' => now()->subMonth()->startOfMonth()])->save();

        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopOverview::class)
            ->assertSee('Orders today')
            ->assertSee('950 RSD')
            ->assertDontSee('1.800 RSD');
    }
}
