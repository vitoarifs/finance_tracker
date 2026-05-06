<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Gaji', 'type' => 'income', 'user_id' => null],
            ['name' => 'Makanan', 'type' => 'expense', 'user_id' => null],
            ['name' => 'Transport', 'type' => 'expense', 'user_id' => null],
        ]);
    }
}
