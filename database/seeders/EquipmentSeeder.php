<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $equipments = [
            [
                'name' => 'Tenda Dome 4 Orang',
                'slug' => 'tenda-dome-4-orang',
                'category_id' => 1,
                'description' => 'Tenda dome kapasitas 4 orang, waterproof, mudah dipasang',
                'price_per_day' => 150000,
                'stock' => 10,
                'is_available' => true,
            ],
            [
                'name' => 'Tenda Camping 2 Orang',
                'slug' => 'tenda-camping-2-orang',
                'category_id' => 1,
                'description' => 'Tenda camping kapasitas 2 orang, ringan dan mudah dibawa',
                'price_per_day' => 100000,
                'stock' => 15,
                'is_available' => true,
            ],
            [
                'name' => 'Sleeping Bag Premium',
                'slug' => 'sleeping-bag-premium',
                'category_id' => 2,
                'description' => 'Sleeping bag dengan bahan berkualitas, nyaman digunakan di suhu rendah',
                'price_per_day' => 50000,
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'name' => 'Matras Camping Single',
                'slug' => 'matras-camping-single',
                'category_id' => 3,
                'description' => 'Matras camping single size, empuk dan ringan',
                'price_per_day' => 30000,
                'stock' => 25,
                'is_available' => true,
            ],
            [
                'name' => 'Kompor Gas Portable',
                'slug' => 'kompor-gas-portable',
                'category_id' => 4,
                'description' => 'Kompor gas portable, praktis dan efisien',
                'price_per_day' => 40000,
                'stock' => 12,
                'is_available' => true,
            ],
            [
                'name' => 'Tas Carrier 60L',
                'slug' => 'tas-carrier-60l',
                'category_id' => 5,
                'description' => 'Tas carrier kapasitas 60L, banyak kantong dan nyaman dipakai',
                'price_per_day' => 60000,
                'stock' => 10,
                'is_available' => true,
            ],
            [
                'name' => 'Senter LED Rechargeable',
                'slug' => 'senter-led-rechargeable',
                'category_id' => 6,
                'description' => 'Senter LED dengan baterai rechargeable, terang dan awet',
                'price_per_day' => 25000,
                'stock' => 30,
                'is_available' => true,
            ],
        ];

        foreach ($equipments as $equipment) {
            // Cek apakah equipment sudah ada berdasarkan slug
            $existing = DB::table('equipments')->where('slug', $equipment['slug'])->first();
            
            if (!$existing) {
                DB::table('equipments')->insert($equipment);
            }
        }
    }
}