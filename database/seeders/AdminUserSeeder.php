<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@rotary.test')],
            [
                'name' => env('ADMIN_NAME', 'Desktop Admin'),
                'password' => env('ADMIN_PASSWORD', 'password'),
            ],
        );

        $user->assignRole('super_admin');
    }
}
