<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Smartphone
            [
                'category_id' => 1,
                'name' => 'Samsung Galaxy S23 Ultra',
                'description' => 'Smartphone flagship Samsung dengan kamera 200MP dan S-Pen',
                'price' => 18999000,
                'stock' => 15
            ],
            [
                'category_id' => 1,
                'name' => 'iPhone 15 Pro Max',
                'description' => 'iPhone terbaru dengan chip A17 Pro dan kamera 48MP',
                'price' => 22999000,
                'stock' => 10
            ],
            [
                'category_id' => 1,
                'name' => 'Xiaomi 13T Pro',
                'description' => 'Smartphone gaming dengan MediaTek Dimensity 9200+',
                'price' => 7999000,
                'stock' => 25
            ],
            
            // Laptop
            [
                'category_id' => 2,
                'name' => 'MacBook Pro 14" M3',
                'description' => 'MacBook Pro dengan chip M3, 16GB RAM, 512GB SSD',
                'price' => 29999000,
                'stock' => 8
            ],
            [
                'category_id' => 2,
                'name' => 'ASUS ROG Zephyrus G14',
                'description' => 'Laptop gaming dengan AMD Ryzen 9, RTX 4060',
                'price' => 24999000,
                'stock' => 12
            ],
            [
                'category_id' => 2,
                'name' => 'Dell XPS 13',
                'description' => 'Ultrabook premium dengan Intel Core i7 Gen 13',
                'price' => 18999000,
                'stock' => 10
            ],
            
            // Aksesoris
            [
                'category_id' => 3,
                'name' => 'Anker PowerBank 20000mAh',
                'description' => 'PowerBank fast charging 65W dengan 3 port USB',
                'price' => 899000,
                'stock' => 50
            ],
            [
                'category_id' => 3,
                'name' => 'Baseus GaN Charger 100W',
                'description' => 'Charger GaN dengan 4 port USB-C dan USB-A',
                'price' => 599000,
                'stock' => 40
            ],
            [
                'category_id' => 3,
                'name' => 'Spigen Case iPhone 15 Pro',
                'description' => 'Case pelindung dengan MagSafe compatibility',
                'price' => 399000,
                'stock' => 60
            ],
            
            // Audio
            [
                'category_id' => 4,
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone noise cancelling premium dengan Hi-Res Audio',
                'price' => 5499000,
                'stock' => 20
            ],
            [
                'category_id' => 4,
                'name' => 'AirPods Pro 2',
                'description' => 'True wireless earbuds dengan ANC dan Spatial Audio',
                'price' => 3999000,
                'stock' => 30
            ],
            [
                'category_id' => 4,
                'name' => 'JBL Flip 6',
                'description' => 'Portable Bluetooth speaker dengan IP67 waterproof',
                'price' => 1899000,
                'stock' => 35
            ],
            
            // Komponen PC
            [
                'category_id' => 5,
                'name' => 'Corsair Vengeance RGB 32GB DDR5',
                'description' => 'RAM DDR5 6000MHz dengan RGB lighting',
                'price' => 3299000,
                'stock' => 18
            ],
            [
                'category_id' => 5,
                'name' => 'Samsung 990 PRO 2TB NVMe SSD',
                'description' => 'SSD NVMe Gen 4 dengan kecepatan baca 7450MB/s',
                'price' => 4999000,
                'stock' => 15
            ],
            [
                'category_id' => 5,
                'name' => 'RTX 4070 Ti SUPER',
                'description' => 'VGA gaming dengan 16GB GDDR6X VRAM',
                'price' => 14999000,
                'stock' => 8
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
