<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admins = [
            ['email' => 'admin@airaconecta.test', 'name' => 'Administrador'],
        ];

        foreach ($admins as $data) {
            $admin = User::firstOrNew(['email' => $data['email']]);

            if (! $admin->exists) {
                $admin->name = $data['name'];
                $admin->password = 'Admin12345';
                $admin->email_verified_at = now();
            }

            $admin->role = User::ROLE_ADMIN;
            $admin->save();
        }

        $student = User::firstOrNew(['email' => 'test@example.com']);

        if (! $student->exists) {
            $student->name = 'Test User';
            $student->password = 'password';
            $student->email_verified_at = now();
            $student->save();
        }
    }
}