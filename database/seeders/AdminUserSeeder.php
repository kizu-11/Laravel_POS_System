<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $username = (string) config('pos.admin.username', 'admin');

        if (User::where('username', $username)->exists()) {
            return;
        }

        $password = (string) config('pos.admin.password');

        if ($username === '' || $password === '') {
            throw new RuntimeException('Set POS_ADMIN_USERNAME and POS_ADMIN_PASSWORD before running the admin seeder.');
        }

        if (app()->environment('production') && $password === 'ChangeMe123!') {
            throw new RuntimeException('Set a unique POS_ADMIN_PASSWORD in production before seeding.');
        }

        User::create([
            'username' => $username,
            'full_name' => (string) config('pos.admin.name', 'System Administrator'),
            'password' => Hash::make($password),
        ]);
    }
}
