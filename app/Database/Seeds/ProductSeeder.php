<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
         $data = [
            [
                'name'        => 'Classic White Shirt',
                'description' => 'A timeless white shirt perfect for all occasions.',
                'price'       => 49.99,
                'image'       => 'shirt.png',
            ],
            [
                'name'        => 'Slim Laptop',
                'description' => 'Lightweight laptop for work and study.',
                'price'       => 899.00,
                'image'       => 'laptop.png',
            ],
            [
                'name'        => 'Gaming Mouse',
                'description' => 'High precision mouse with RGB lighting.',
                'price'       => 59.99,
                'image'       => 'mouse.png',
            ],
            [
                'name'        => 'Wireless Headphones',
                'description' => 'Noise-cancelling wireless headphones with long battery life.',
                'price'       => 129.00,
                'image'       => 'headphones.png',
            ],
            [
                'name'        => 'Mechanical Keyboard',
                'description' => 'RGB backlit keyboard with tactile switches.',
                'price'       => 99.00,
                'image'       => 'keyboard.png',
            ],
        ];


        // Insert data
        $this->db->table('products')->insertBatch($data);
    }
}
