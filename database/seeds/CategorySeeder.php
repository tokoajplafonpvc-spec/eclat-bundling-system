<?php

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Material Bangunan', 'slug' => 'material-bangunan', 'description' => 'Bahan baku utama untuk bangunan'],
            ['name' => 'Peralatan', 'slug' => 'peralatan', 'description' => 'Alat-alat konstruksi dan pertukangan'],
            ['name' => 'Cat & Finishing', 'slug' => 'cat-finishing', 'description' => 'Cat, thinner, dan finishing materials'],
            ['name' => 'Kayu & Besi', 'slug' => 'kayu-besi', 'description' => 'Bahan kayu dan besi untuk struktur'],
            ['name' => 'Kaca & Cermin', 'slug' => 'kaca-cermin', 'description' => 'Kaca dan cermin berbagai ukuran'],
            ['name' => 'Perlengkapan Keamanan', 'slug' => 'perlengkapan-keamanan', 'description' => 'APD dan perlengkapan keselamatan'],
        ];

        foreach ($categories as $category) {
            Category::create(array_merge($category, ['is_active' => true, 'sort_order' => 0]));
        }
    }
}
