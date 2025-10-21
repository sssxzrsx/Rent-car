<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'full_name' => 'Иванов Иван Иванович',
                'phone' => '+79991234567',
                'email' => 'ivanov@example.com',
                'password' => Hash::make('password123'),
                'driver_license_series' => '1234',
                'driver_license_number' => '567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'full_name' => 'Логвинов Максим Игорьевич',
                'phone' => '+79292600703',
                'email' => 'Maksik.osu@example.com',
                'password' => Hash::make('password123'),
                'driver_license_series' => '4321',
                'driver_license_number' => '098765',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'full_name' => 'Сидорова Мария Александровна',
                'phone' => '+79001234567',
                'email' => 'sidorova@example.com',
                'password' => Hash::make('password123'),
                'driver_license_series' => '9876',
                'driver_license_number' => '543210',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
