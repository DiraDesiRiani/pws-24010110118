<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'NTT')->firstOrFail();

        $cities = [
            ['code' => '53.01', 'name' => 'Kabupaten Kupang'],
            ['code' => '53.08', 'name' => 'Kabupaten Ende'],
            ['code' => '53.15', 'name' => 'Kabupaten Manggarai Barat'],
            ['code' => '53.71', 'name' => 'Kota Kupang'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}