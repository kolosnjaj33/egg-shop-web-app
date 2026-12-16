<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => config('admin.email')],
            [
                'first_name' => 'Admin',
                'last_name' => '',
                'password' => config('admin.password'),
                'email_verified_at' => now(),
            ],
        );

        $admin->forceFill(['is_admin' => true])->save();
    }
}
