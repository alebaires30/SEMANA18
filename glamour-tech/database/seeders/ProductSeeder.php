<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop HP Victus 16',
                'description' => 'Portátil para creadores con procesador AMD Ryzen 7 y RTX 4060.',
                'unit_price' => 1350.00,
                'stock_level' => 12,
                'sku_code' => 'LAP-HP-001'
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Smartphone con Inteligencia Artificial, 512GB y cámara de 200MP.',
                'unit_price' => 1399.99,
                'stock_level' => 18,
                'sku_code' => 'SAM-S24U-512'
            ],
            [
                'name' => 'Monitor LG UltraGear',
                'description' => 'Monitor gaming de 32 pulgadas, 165Hz y panel Nano IPS 1ms.',
                'unit_price' => 550.00,
                'stock_level' => 15,
                'sku_code' => 'MON-LG-UG'
            ],
            [
                'name' => 'Teclado Mecánico Logitech G Pro X',
                'description' => 'Teclado TKL diseñado para esports con switches intercambiables.',
                'unit_price' => 145.00,
                'stock_level' => 25,
                'sku_code' => 'KB-LOG-PRO'
            ],
            [
                'name' => 'AirPods Pro (2da gen)',
                'description' => 'Audífonos inalámbricos Apple con cancelación activa de ruido premium.',
                'unit_price' => 249.00,
                'stock_level' => 45,
                'sku_code' => 'AP-PRO-2G'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
