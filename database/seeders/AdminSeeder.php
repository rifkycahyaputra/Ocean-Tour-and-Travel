<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('admin.bootstrap.email');
        $name = config('admin.bootstrap.name', 'Administrator');
        $password = config('admin.bootstrap.password');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('Set a valid ADMIN_EMAIL before running AdminSeeder.');
        }

        if (! is_string($password) || strlen($password) < 16) {
            throw new \InvalidArgumentException('Set an ADMIN_PASSWORD with at least 16 characters before running AdminSeeder.');
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => is_string($name) && $name !== '' ? $name : 'Administrator',
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
