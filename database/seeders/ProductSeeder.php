<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Classic Krishna Health Mix',
                'description' => 'Our original ancient blend of 14 sprouted grains, pulses, and nuts. Perfect for growing children and wellness-conscious adults.',
                'price' => 349,
                'old_price' => 450,
                'image' => 'products/classic.png',
                'featured' => 1,
            ],
            [
                'name' => 'Sprouted Millet Blend',
                'description' => 'A potent mix of 9 essential millets specially germinated to unlock maximum bioavailability and digestive enzymes.',
                'price' => 499,
                'old_price' => 599,
                'image' => 'products/sprouted.png',
                'featured' => 1,
            ],
            [
                'name' => 'Womens Wellness Support',
                'description' => 'Crafted with specific nutrients for hormone balance and energy. Includes Shatavari and iron-rich seeds.',
                'price' => 420,
                'old_price' => 550,
                'image' => 'products/womens.png',
                'featured' => 1,
            ],
        ];

        foreach($products as $product) {
            $product['slug'] = Str::slug($product['name']);
            Product::create($product);
        }
    }
}
