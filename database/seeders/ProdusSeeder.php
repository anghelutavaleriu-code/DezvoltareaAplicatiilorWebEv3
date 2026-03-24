<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produs;
use App\Models\Imagine;

class ProdusSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nume'       => 'Laptop ASUS VivoBook 15',
                'pret'       => 3299.99,
                'cantitate'  => 12,
                'producator' => 'ASUS',
                'nota'       => 4,
            ],
            [
                'nume'       => 'Monitor Samsung 27"',
                'pret'       => 1249.50,
                'cantitate'  => 8,
                'producator' => 'Samsung',
                'nota'       => 5,
            ],
            [
                'nume'       => 'Tastatură Mecanică Logitech G Pro',
                'pret'       => 699.00,
                'cantitate'  => 25,
                'producator' => 'Logitech',
                'nota'       => 5,
            ],
            [
                'nume'       => 'Mouse Wireless Logitech MX Master 3',
                'pret'       => 449.99,
                'cantitate'  => 3,
                'producator' => 'Logitech',
                'nota'       => 4,
            ],
            [
                'nume'       => 'SSD Samsung 970 EVO 1TB',
                'pret'       => 389.00,
                'cantitate'  => 0,
                'producator' => 'Samsung',
                'nota'       => 5,
            ],
            [
                'nume'       => 'Căști Sony WH-1000XM5',
                'pret'       => 1399.00,
                'cantitate'  => 6,
                'producator' => 'Sony',
                'nota'       => 5,
            ],
            [
                'nume'       => 'Webcam Logitech C920',
                'pret'       => 349.00,
                'cantitate'  => 15,
                'producator' => 'Logitech',
                'nota'       => 3,
            ],
            [
                'nume'       => 'Placă Video NVIDIA RTX 4070',
                'pret'       => 2899.00,
                'cantitate'  => 2,
                'producator' => 'NVIDIA',
                'nota'       => 5,
            ],
        ];

        foreach ($products as $product) {
            Produs::create($product);
        }
    }
}
