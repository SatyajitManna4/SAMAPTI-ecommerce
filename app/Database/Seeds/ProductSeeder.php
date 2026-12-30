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
                'product_name'        => 'Adjustable Aluminum Laptop Stand',
                'product_description' => 'Foldable ergonomic riser with 6 height angles and ventilated open-back cooling for 10 to 15.6-inch laptops.',
                'price'               => 899.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSRx6E_gwKTBzqFZeX9zjIrA2CTDnw2s_ZGFhXhXwYhw&s=10',
            ],
            [
                'id'                  => 3,
                'product_name'        => '1080p Full HD Streaming Webcam',
                'product_description' => 'Crisp 60fps video camera with built-in dual noise-reducing microphones, auto light correction, and privacy shutter.',
                'price'               => 3299.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTKeY428AeCGVXmsg_xihkxMpvj_TrQOCMU46ALhv1lAg&s=10',
            ],
            [
                'id'                  => 4,
                'product_name'        => 'Waterproof Portable Bluetooth Speaker',
                'product_description' => 'Ultra-compact IP67 waterproof and dustproof speaker delivering punchy bass and 5 hours of playtime.',
                'price'               => 2499.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvi6qjFBoJ7buFNUMJJzO1XhDXhlpc1IbIQ--K_8zIxg&s=10',
            ],
            [
                'id'                  => 5,
                'product_name'        => 'Vertical Ergonomic Wireless Mouse',
                'product_description' => '57-degree vertical handshake design with quiet clicks, adjustable 4000 DPI, and dual Bluetooth/USB connectivity.',
                'price'               => 5440.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMELg0q6-ON10t4kUuVdyagqC4vI-VjZq_4NjM6xqG_w&s=10',
            ],
            [
                'id'                  => 6,
                'product_name'        => '20000mAh Fast Charging Power Bank',
                'product_description' => 'High-capacity portable charger with 22.5W dual USB-C and USB-A output ports and LED battery display.',
                'price'               => 1799.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBNzK1kCKh81F5Az9UgBX3nZbVXWPJGw2jzjzIul0U1A&s=10',
            ],
            [
                'id'                  => 7,
                'product_name'        => 'Smart Fitness Watch',
                'product_description' => 'Track your heart rate, daily steps, and sleep cycles with a water-resistant AMOLED display.',
                'price'               => 2499.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSLLVRIN_BkB3C0dQWngoWUyvk_mqpCf0i0pLJc3nnRHQ&s=10',
            ],
            [
                'id'                  => 8,
                'product_name'        => '1TB Portable External SSD',
                'product_description' => 'Ultra-fast USB 3.2 Gen 2 solid-state drive offering up to 1050MB/s read speeds in a shock-resistant metal body.',
                'price'               => 8499.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQKHOqPT9iAxXNfqEP4z9-Hea6pxNa66gksN9clO73LnQ&s=10',
            ],
            [
                'id'                  => 9,
                'product_name'        => '7-in-1 USB-C Multiport Hub',
                'product_description' => 'Aluminum adapter featuring 4K HDMI output, 100W Power Delivery charging, SD/TF card readers, and 3 USB 3.0 ports.',
                'price'               => 1499.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS-qyXn6kE7kGZG_M2Botg1US1Hbku6sYGNVopO-wppZA&s=10',
            ],
            [
                'id'                  => 10,
                'product_name'        => 'Mechanical Gaming Keyboard',
                'product_description' => 'Tactile blue switches with customizable RGB backlighting and a durable aluminum frame.',
                'price'               => 3299.00,
                'product_image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRb6HQnwyso1VlJwxKwyJzpmDYbkayp3TabeQccaUGg7A&s=10',
            ],
            

        ];

        $this->db->table('products')->insertBatch($data);
    }
}
