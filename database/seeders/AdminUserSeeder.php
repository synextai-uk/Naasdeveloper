<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'NAAS Admin');
        $username = env('ADMIN_USERNAME', 'admin');
        $email = env('ADMIN_EMAIL', 'admin@gmail.com');
        $password = env('ADMIN_PASSWORD', 'Admin@123');

        $user = User::query()
            ->where('username', $username)
            ->orWhere('email', $email)
            ->orWhere('email', 'admin@naasdeveloperspk.com')
            ->orderBy('id')
            ->first();

        if (! $user) {
            User::query()->create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => $password,
            ]);

            return;
        }

        $migratingLogin = strcasecmp((string) $user->email, $email) !== 0;

        $user->forceFill([
            'name' => $user->name ?: $name,
            'username' => $username,
            'email' => $email,
        ]);

        if ($migratingLogin) {
            $user->password = $password;
        }

        $user->save();
    }
}
