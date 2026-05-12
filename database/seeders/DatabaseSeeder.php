<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nik' => '000000',
            'name' => 'Super Administrator',
            'username' => 'superadmin',
            'email' => 'admin@absensiweb.com',
            'no_hp' => '080000000000',
            'jabatan' => 'admin',
            'role' => 'superadmin',
            'password' => Hash::make('password'),
        ]);
    }
}
