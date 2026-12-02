<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('UKS_PETUGAS_EMAIL', 'petugas@ukskatelizer.test')],
            [
                'name' => env('UKS_PETUGAS_NAME', 'Petugas UKS'),
                'password' => Hash::make(env('UKS_PETUGAS_PASSWORD', 'password123')),
                'role' => 'petugas',
            ]
        );
    }
}
