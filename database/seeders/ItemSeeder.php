<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Notebook',
            'price' => 3.5,
            'stock' => 20
        ]);

        Item::create([
            'name' => 'Pen',
            'price' => 1.5,
            'stock' => 50
        ]);

        Item::create([
            'name' => 'Eraser',
            'price' => 0.5,
            'stock' => 30
        ]);

        Item::create([
            'name' => 'Pencil',
            'price' => 1,
            'stock' => 40
        ]);

        Item::create([
            'name' => 'Bag',
            'price' => 10,
            'stock' => 15
        ]);
    }
}
