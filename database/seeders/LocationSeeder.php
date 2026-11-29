<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['name' => 'Lab Lanjut 1', 'slug' => 'lab-lanjut-1', 'description' => 'Lab Komputer Lanjut 1 Gedung Fasilkom'],
            ['name' => 'Lab Lanjut 2', 'slug' => 'lab-lanjut-2', 'description' => 'Lab Komputer Lanjut 1 Gedung Fasilkom'],
            ['name' => 'Lab Dasar 1', 'slug' => 'lab-dasar-1', 'description' => 'Lab Komputer Dasar 1 Gedung Fasilkom'],
            ['name' => 'Lab Dasar 2', 'slug' => 'lab-dasar-2', 'description' => 'Lab Komputer Dasar 2 Gedung Fasilkom'],
            ['name' => 'FASILKOM 4.79-5', 'slug' => 'fasilkom-479-5', 'description' => null],
            ['name' => 'FASILKOM 4.76-2', 'slug' => 'fasilkom-476-2', 'description' => null],
            ['name' => 'FASILKOM 4.75-1', 'slug' => 'fasilkom-475-1', 'description' => null],
            ['name' => 'FASILKOM 4.77-3', 'slug' => 'fasilkom-477-3', 'description' => null],
            ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Kategori yang tidak terdaftar'],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(
                ['slug' => $location['slug']],
                [
                    'name' => $location['name'],
                    'description' => $location['description'],
                ],
            );
        }
    }
}
