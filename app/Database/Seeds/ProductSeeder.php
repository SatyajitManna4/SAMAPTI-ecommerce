<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id'                  => 1,
                'product_name'        => 'Wireless Noise-Canceling Headphones',
                'product_description' => 'Experience crystal-clear sound with active noise cancellation and 30-hour battery life.',
                'price'               => 4999.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ21GJx3SMynkcgDIdUhYTAYQC4t9eZ-X_LPj4mEovHMw&s=10',
            ],
            [
                'id'                  => 2,
                'product_name'        => 'Smart Fitness Watch',
                'product_description' => 'Track your heart rate, daily steps, and sleep cycles with a water-resistant AMOLED display.',
                'price'               => 2499.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSLLVRIN_BkB3C0dQWngoWUyvk_mqpCf0i0pLJc3nnRHQ&s=10',
            ],
            [
                'id'                  => 3,
                'product_name'        => 'Mechanical Gaming Keyboard',
                'product_description' => 'Tactile blue switches with customizable RGB backlighting and a durable aluminum frame.',
                'price'               => 3299.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRb6HQnwyso1VlJwxKwyJzpmDYbkayp3TabeQccaUGg7A&s=10',
            ],
        ];

        $this->db->table('products')->insertBatch($data);
    }
}
