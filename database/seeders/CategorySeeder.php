<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create(['name' => 'Traktor Roda 2', 'type' => 'alsintan']);
        Category::create(['name' => 'Traktor Roda 4', 'type' => 'alsintan']);
        Category::create(['name' => 'Pompa Air', 'type' => 'alsintan']);
        Category::create(['name' => 'Cultivator', 'type' => 'alsintan']);
        Category::create(['name' => 'Combine Harvester', 'type' => 'alsintan']);
    }
}