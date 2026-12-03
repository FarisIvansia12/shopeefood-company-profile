<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            if (! app()->environment(['local', 'testing'])) {
                throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before seeding an administrator in production.');
            }

            $email ??= 'admin@example.com';
            $password ??= 'password';
        }

        AdminUser::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
            ],
        );
    }
}
