<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $nama = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (!$nama || !$email || !$password) {
            throw new RuntimeException(
                'Konfigurasi akun admin belum lengkap di file .env.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $nama,
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );
    }
}
