<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create(['name' => 'Laptop', 'price' => 999.99, 'stock' => 10]);
        Item::create(['name' => 'Mouse', 'price' => 25.50, 'stock' => 50]);
        Item::create(['name' => 'Keyboard', 'price' => 45.00, 'stock' => 30]);
        Item::create(['name' => 'Monitor', 'price' => 199.99, 'stock' => 15]);
        Item::create(['name' => 'Headphones', 'price' => 89.99, 'stock' => 25]);
    }
}