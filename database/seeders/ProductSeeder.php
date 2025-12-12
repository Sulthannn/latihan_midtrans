<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->delete();

        Product::insert([
            [
                'name'        => 'Kopi Susu Gula Aren',
                'price'       => 25000,
                'description' => 'Kopi susu kekinian dengan gula aren premium.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Roti Bakar Coklat Keju',
                'price'       => 20000,
                'description' => 'Roti bakar renyah dengan isian coklat dan keju.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Teh Tarik Dingin',
                'price'       => 15000,
                'description' => 'Teh tarik segar disajikan dingin.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}