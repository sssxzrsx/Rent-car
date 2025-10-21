<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('cars')->insert([
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'Maybach S-Класс W222 рестайлинг',
                'plate_number' => 'M777MM777',
                'status' => 'доступен',
                'characteristics' => 'Бензин, АКПП, Кондиционер, 2.5 л, 469 л.с.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Camri',
                'plate_number' => 'A035MP77',
                'status' => 'забронирован',
                'characteristics' => 'Бензин, МКПП, 1.6 л, 123 л.с.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand' => 'Hyundai',
                'model' => 'Tucson',
                'plate_number' => 'Н789ОР77',
                'status' => 'в ремонте',
                'characteristics' => 'Дизель, АКПП, 2.0 л, 185 л.с., 4WD',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'E63 W212',
                'plate_number' => 'O727CY72',
                'status' => 'доступен',
                'characteristics' => 'Бензин, АКПП, Пневмоподвеска, M157.984, 860 л.с.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
