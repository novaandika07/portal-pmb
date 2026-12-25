<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed the admin account using credentials from configuration (.env).
     */
    public function run(): void
    {
        $name = config('pmb.admin.name', 'Admin PMB');
        $email = config('pmb.admin.email');
        $password = config('pmb.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('AdminSeeder dilewati: ADMIN_EMAIL atau ADMIN_PASSWORD belum diatur di .env.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
            ],
        );
    }
}
