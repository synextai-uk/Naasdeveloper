<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@naasdeveloperspk.com')],
            [
                'name' => env('ADMIN_NAME', 'NAAS Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMeNow!2026')),
            ]
        );
    }
}
