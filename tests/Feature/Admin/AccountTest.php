<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_a_guest_is_sent_to_the_admin_sign_in(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_a_customer_account_cannot_open_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_the_wrong_password_is_rejected(): void
    {
        Livewire::test(Login::class)
            ->fillForm([
                'email' => config('admin.email'),
                'password' => 'not-the-password',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_a_customer_cannot_sign_in_to_admin(): void
    {
        $user = User::factory()->create();

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_the_admin_can_list_update_and_delete_an_account(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $user = User::factory()->create([
            'first_name' => 'Mila',
            'last_name' => 'Jovanovic',
            'email' => 'mila@example.com',
            'phone' => '0611111111',
            'delivery_address' => 'Dunavska 2',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$user])
            ->assertSee('mila@example.com')
            ->assertSee('Dunavska 2');

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm([
                'first_name' => 'Mila',
                'last_name' => 'Petrovic',
                'email' => 'mila@example.com',
                'phone' => '0622222222',
                'delivery_address' => 'Zmaj Jovina 8',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Petrovic', $user->last_name);
        $this->assertSame('0622222222', $user->phone);
        $this->assertSame('Mila Petrovic', $user->name);

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertNull($user->fresh());
    }
}
