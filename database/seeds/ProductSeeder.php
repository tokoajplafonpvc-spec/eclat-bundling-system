<?php

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['sku' => 'SEMEN001', 'name' => 'Semen Portland 50kg', 'price' => 65000, 'cost' => 55000, 'stock' => 100, 'min_stock' => 10, 'category' => 'Material Bangunan', 'unit' => 'bag'],
            ['sku' => 'PASIR001', 'name' => 'Pasir Beton 1m3', 'price' => 150000, 'cost' => 120000, 'stock' => 50, 'min_stock' => 10, 'category' => 'Material Bangunan', 'unit' => 'm3'],
            ['sku' => 'BATA001', 'name' => 'Bata Merah 1000pcs', 'price' => 450000, 'cost' => 380000, 'stock' => 30, 'min_stock' => 5, 'category' => 'Material Bangunan', 'unit' => 'bundle'],
            ['sku' => 'CAT001', 'name' => 'Cat Tembok 20L', 'price' => 350000, 'cost' => 280000, 'stock' => 80, 'min_stock' => 10, 'category' => 'Cat & Finishing', 'unit' => 'bucket'],
            ['sku' => 'KUAS001', 'name' => 'Kuas Cat 4"', 'price' => 45000, 'cost' => 30000, 'stock' => 200, 'min_stock' => 20, 'category' => 'Peralatan', 'unit' => 'pcs'],
            ['sku' => 'PIPA001', 'name' => 'Pipa PVC 1"', 'price' => 25000, 'cost' => 18000, 'stock' => 150, 'min_stock' => 20, 'category' => 'Material Bangunan', 'unit' => 'pcs'],
            ['sku' => 'KAYU001', 'name' => 'Kayu Jati 5x10', 'price' => 200000, 'cost' => 150000, 'stock' => 40, 'min_stock' => 5, 'category' => 'Kayu & Besi', 'unit' => 'pcs'],
            ['sku' => 'KACA001', 'name' => 'Kaca Transparan 5mm', 'price' => 150000, 'cost' => 110000, 'stock' => 20, 'min_stock' => 3, 'category' => 'Kaca & Cermin', 'unit' => 'pcs'],
            ['sku' => 'HELM001', 'name' => 'Helm Proyek', 'price' => 75000, 'cost' => 50000, 'stock' => 100, 'min_stock' => 10, 'category' => 'Perlengkapan Keamanan', 'unit' => 'pcs'],
            ['sku' => 'SARUNG001', 'name' => 'Sarung Tangan Kerja', 'price' => 35000, 'cost' => 20000, 'stock' => 250, 'min_stock' => 30, 'category' => 'Perlengkapan Keamanan', 'unit' => 'pair'],
            ['sku' => 'THINNER001', 'name' => 'Thinner 4L', 'price' => 85000, 'cost' => 65000, 'stock' => 60, 'min_stock' => 10, 'category' => 'Cat & Finishing', 'unit' => 'gallon'],
            ['sku' => 'BATU001', 'name' => 'Batu Mesin 14"', 'price' => 45000, 'cost' => 30000, 'stock' => 40, 'min_stock' => 5, 'category' => 'Peralatan', 'unit' => 'pcs'],
        ];

        foreach ($products as $product) {
            $category = Category::where('name', $product['category'])->first();
            Product::create([
                'sku' => $product['sku'],
                'name' => $product['name'],
                'price' => $product['price'],
                'cost' => $product['cost'],
                'stock' => $product['stock'],
                'min_stock' => $product['min_stock'],
                'unit' => $product['unit'],
                'category_id' => $category->id,
                'description' => 'Produk berkualitas tinggi untuk kebutuhan konstruksi',
                'is_active' => true,
            ]);
        }
    }
}
