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
            ['city_code' => '53.01', 'code' => '53.01.04', 'name' => 'Semau'],
            ['city_code' => '53.01', 'code' => '53.01.05', 'name' => 'Kupang Barat'],
            ['city_code' => '53.08', 'code' => '53.08.01', 'name' => 'Nangapanda'],
            ['city_code' => '53.08', 'code' => '53.08.04', 'name' => 'Ndona'],
            ['city_code' => '53.15', 'code' => '53.15.05', 'name' => 'Komodo'],
            ['city_code' => '53.15', 'code' => '53.15.01', 'name' => 'Macang Pacar'],
            ['city_code' => '53.71', 'code' => '53.71.01', 'name' => 'Alak'],
            ['city_code' => '53.71', 'code' => '53.71.02', 'name' => 'Maulafa'],
        ];

        foreach ($districts as $district) {
            $city = City::where('code', $district['city_code'])->firstOrFail();

            District::create([
                'city_id' => $city->id,
                'code' => $district['code'],
                'name' => $district['name'],
            ]);
        }
    }
}