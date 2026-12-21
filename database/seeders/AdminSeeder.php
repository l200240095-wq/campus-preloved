<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (!is_string($password) || trim($password) === '') {
            throw new \RuntimeException(
                'ADMIN_PASSWORD belum diatur di file .env.'
            );
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@campuspreloved.com'],
            [
                'name' => 'Administrator',
                'password' => $password,
                'no_whatsapp' => null,
            ]
        );

        $admin->forceFill([
            'role' => 'admin',
        ])->save();
    }
}
