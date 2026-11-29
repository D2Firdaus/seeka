<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Charger', 'slug' => 'charger'],
            ['name' => 'Kunci', 'slug' => 'kunci'],
            ['name' => 'Dompet', 'slug' => 'dompet'],
            ['name' => 'Kartu', 'slug' => 'kartu'],
            ['name' => 'Smartphone', 'slug' => 'smartphone'],
            ['name' => 'Lainnya', 'slug' => 'lainnya'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']],
            );
        }
    }
}
