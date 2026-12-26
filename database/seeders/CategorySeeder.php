<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Fiction', 'Fantasy', 'Young Adult', "Children's", 'Filipiniana', 'Science', 'Technology', 'History', 'Self-Help', 'Reference'] as $name) {
            Category::create(['name' => $name]);
        }
    }
}
