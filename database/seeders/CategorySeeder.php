<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tenda',
                'slug' => 'tenda',
                'description' => 'Berbagai jenis tenda untuk camping',
                'icon' => 'tent',
            ],
            [
                'name' => 'Sleeping Bag',
                'slug' => 'sleeping-bag',
                'description' => 'Kantong tidur untuk kenyamanan saat camping',
                'icon' => 'bed',
            ],
            [
                'name' => 'Matras',
                'slug' => 'matras',
                'description' => 'Matras untuk alas tidur yang nyaman',
                'icon' => 'square',
            ],
            [
                'name' => 'Kompor & Alat Masak',
                'slug' => 'kompor-alat-masak',
                'description' => 'Peralatan memasak untuk kegiatan outdoor',
                'icon' => 'flame',
            ],
            [
                'name' => 'Tas Carrier',
                'slug' => 'tas-carrier',
                'description' => 'Tas punggung untuk membawa peralatan camping',
                'icon' => 'package',
            ],
            [
                'name' => 'Penerangan',
                'slug' => 'penerangan',
                'description' => 'Senter dan lampu untuk penerangan saat camping',
                'icon' => 'zap',
            ],
        ];

        foreach ($categories as $category) {
            // Cek apakah kategori sudah ada berdasarkan slug
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}