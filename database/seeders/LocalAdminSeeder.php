<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class LocalAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $email = config('seeding.local_admin_email');
        $password = config('seeding.local_admin_password');
        if (($email === null || $email === '') && ($password === null || $password === '')) {
            return;
        }

        if (! is_string($email) || strlen($email) > 254 || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($password) || strlen($password) < 16 || strlen($password) > 72) {
            throw new InvalidArgumentException('Sediakan email lokal yang valid dan kata sandi admin sepanjang 16–72 byte.');
        }

        User::firstOrCreate(['email' => $email], [
            'name' => 'Admin Kelurahan Dermo',
            'password' => $password,
            'role' => User::ADMIN_ROLE,
        ]);
    }
}
