<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'name' => 'Kambing',
            'price' => 2000000,
            'image' => 'product/kambing.jpeg',
            'stock' => 10,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('products')->insert([
            'name' => 'kucing',
            'price' => 45000000,
            'image' => 'product/kucing.jpeg',
            'stock' => 39,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('products')->insert([
            'name' => 'alpaka',
            'price' => 50000000,
            'image' => 'product/alpaka.jpeg',
            'stock' => 20,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('products')->insert([
            'name' => 'burung',
            'price' => 39000000,
            'image' => 'product/burung.jpeg',
            'stock' => 18,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('products')->insert([
            'name' => 'hamster',
            'price' => 55000000,
            'image' => 'product/hamster.jpeg',
            'stock' => 16,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
