<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@force4good.test'],
            [
                'name' => 'Force4Good Admin',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'region' => 'india',
            ],
        );
    }
}
