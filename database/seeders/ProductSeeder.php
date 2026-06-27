<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('role', 'seller')->first();

        if (!$seller) {
            return;
        }

        $products = [
            [
                'name' => 'Smartphone Samsung Galaxy A55',
                'description' => 'Smartphone dengan layar AMOLED 6.6 inci.',
                'price' => 4500000,
                'stock' => 25,
                'status' => 'active',
                'cats' => [3],
            ],
            [
                'name' => 'Kemeja Formal Pria Slim Fit',
                'description' => 'Kemeja lengan panjang berbahan katun premium.',
                'price' => 185000,
                'stock' => 50,
                'status' => 'active',
                'cats' => [1],
            ],
            [
                'name' => 'Blender Philips 600W ProBlend',
                'description' => 'Blender dengan 5 tingkat kecepatan dan jar kaca.',
                'price' => 320000,
                'stock' => 15,
                'status' => 'active',
                'cats' => [4],
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create([
                'user_id' => $seller->id,
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'status' => $data['status'],
            ]);

            $product->categories()->sync($data['cats']);
        }
    }
}