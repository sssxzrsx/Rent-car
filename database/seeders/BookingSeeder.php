<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('bookings')->insert([
            [
                'user_id' => 1,
                'car_id' => 2,
                'booking_date' => now()->subDays(2),
                'status' => 'подтверждено',
                'days' => 5,
                'total_price' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'car_id' => 1,
                'booking_date' => now(),
                'status' => 'ожидание',
                'days' => 3,
                'total_price' => 9000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'car_id' => 4,
                'booking_date' => now()->subDays(1),
                'status' => 'отменено',
                'days' => 7,
                'total_price' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
