<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('portal.accounts.admin');
        $editor = config('portal.accounts.editor');

        if (blank($admin['password'] ?? null)) {
            throw new RuntimeException('ADMIN_PASSWORD belum diisi di file .env.');
        }

        if (blank($editor['password'] ?? null)) {
            throw new RuntimeException('EDITOR_PASSWORD belum diisi di file .env.');
        }

        User::updateOrCreate(
            ['email' => $admin['email']],
            [
                'name' => $admin['name'],
                'password' => $admin['password'],
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => $editor['email']],
            [
                'name' => $editor['name'],
                'password' => $editor['password'],
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
