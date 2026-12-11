<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '65.71' => [
                ['code' => '65.71.01', 'name' => 'Tarakan Barat'],
                ['code' => '65.71.02', 'name' => 'Tarakan Tengah'],
            ],
            '65.01' => [
                ['code' => '65.01.01', 'name' => 'Malinau Kota'],
                ['code' => '65.01.02', 'name' => 'Malinau Barat'],
            ],
            '65.02' => [
                ['code' => '65.02.01', 'name' => 'Tanjung Palas'],
                ['code' => '65.02.02', 'name' => 'Tanjung Selor'],
            ],
            '65.04' => [
                ['code' => '65.04.01', 'name' => 'Nunukan'],
                ['code' => '65.04.02', 'name' => 'Sebatik'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::create($item + ['city_id' => $city->id]);
            }
        }
    }
}