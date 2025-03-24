<?php

namespace Database\Seeders;

use App\Models\Category;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::create(['name' => 'Meat']);
        Category::create(['name' => 'Vegetarian']);
        Category::create(['name' => 'Vegan']);
        Category::create(['name' => 'Gluten Free']);
    }
}
