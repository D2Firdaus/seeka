<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Sinkronkan asset foto ke storage publik
        Storage::disk('public')->makeDirectory('items');
        Storage::disk('public')->makeDirectory('claims');

        $assetPath = database_path('seeders/assets');
        if (File::isDirectory($assetPath.'/items')) {
            File::copyDirectory($assetPath.'/items', storage_path('app/public/items'));
        }
        if (File::isDirectory($assetPath.'/claims')) {
            File::copyDirectory($assetPath.'/claims', storage_path('app/public/claims'));
        }

        // 2. Ambil referensi user, kategori, dan lokasi
        $users = User::all()->keyBy('email');
        $categories = Category::all()->keyBy('slug');
        $locations = Location::all()->keyBy('slug');

        // Item 1: Dompet Yona (Lost)
        $lostWallet = Item::create([
            'user_id' => $users['user1@unsika.ac.id']->user_id,
            'category_id' => $categories['dompet']->category_id,
            'location_id' => $locations['lab-dasar-1']->location_id,
            'type' => 'lost',
            'title' => 'Dompet Yona',
            'description' => 'Dompet Yona Warna Hitam',
            'date_event' => '2026-11-29',
            'status' => 'open',
        ]);
        $lostWallet->images()->createMany([
            ['path' => 'items/obdy3Q1BjYwBcsOtYkmpRTmuM8O8PGhyTE0UdSNG.jpg', 'sort_order' => 0],
            ['path' => 'items/pOXekumP95plvAJFMxTSwQpv9g5Zz1LcQyCDPY4Q.jpg', 'sort_order' => 1],
        ]);

        // Item 2: Dompet Yona (Found, Claimed)
        $foundWallet = Item::create([
            'user_id' => $users['user2@unsika.ac.id']->user_id,
            'category_id' => $categories['dompet']->category_id,
            'location_id' => $locations['lab-dasar-1']->location_id,
            'type' => 'found',
            'title' => 'Dompet Yona',
            'description' => 'Dompet yona warna hitam, ada tulisan di pojok kanan "Yona"',
            'date_event' => '2026-11-29',
            'status' => 'claimed',
        ]);
        $foundWallet->images()->createMany([
            ['path' => 'items/4T7MzTHNGC33KdWaSAOMC9WXb7r1Su24h6bIhNOt.jpg', 'sort_order' => 0],
            ['path' => 'items/Vyz4RKR6tDAF9x1ewZakwZRO37AO4f5tegmrzJVT.jpg', 'sort_order' => 1],
        ]);

        // Item 3: charger laptop asus (Lost)
        $lostCharger = Item::create([
            'user_id' => $users['user3@unsika.ac.id']->user_id,
            'category_id' => $categories['charger']->category_id,
            'location_id' => $locations['fasilkom-475-1']->location_id,
            'type' => 'lost',
            'title' => 'charger laptop asus',
            'description' => 'charger warna hitam merek asus',
            'date_event' => '2026-11-28',
            'status' => 'open',
        ]);
        $lostCharger->images()->create([
            'path' => 'items/yQdB6iebQ7xzWwqznXYjlxsILhtgQVXtj3ThuT0W.jpg',
            'sort_order' => 0,
        ]);

        // Item 4: Thermostat (Found)
        $foundThermostat = Item::create([
            'user_id' => $users['user3@unsika.ac.id']->user_id,
            'category_id' => $categories['lainnya']->category_id,
            'location_id' => $locations['fasilkom-477-3']->location_id,
            'type' => 'found',
            'title' => 'Thermostat',
            'description' => 'Thermostat warna merah',
            'date_event' => '2026-11-26',
            'status' => 'open',
        ]);
        $foundThermostat->images()->create([
            'path' => 'items/Hds7f14lk1Vg5MutEOx4a08Ucd7hWSOQzVPpOKsw.jpg',
            'sort_order' => 0,
        ]);

        // Item 5: Temuan: charger laptop asus (Found)
        Item::create([
            'user_id' => $users['user4@unsika.ac.id']->user_id,
            'category_id' => $categories['charger']->category_id,
            'location_id' => $locations['fasilkom-475-1']->location_id,
            'type' => 'found',
            'title' => 'Temuan: charger laptop asus',
            'description' => 'Merek asus, ada tulisannya Ga kerja 2,3',
            'date_event' => '2026-11-29',
            'status' => 'open',
        ]);

        // Klaim 1: Dompet Yona (Approved)
        Claim::create([
            'found_item_id' => $foundWallet->item_id,
            'claimant_id' => $users['user1@unsika.ac.id']->user_id,
            'lost_item_id' => $lostWallet->item_id,
            'proof_description' => 'Ada uangnya 20k',
            'proof_image' => 'claims/pNyqL9YRLiFxGvZMtBBgtbOZzjd2jD0d2S2eJxhu.jpg',
            'status' => 'approved',
            'verified_by' => $users['admin@unsika.ac.id']->user_id,
            'verified_at' => now(),
            'admin_note' => 'Bisa diambil di TU Fasilkom',
        ]);

        // Klaim 2: Thermostat (Pending)
        Claim::create([
            'found_item_id' => $foundThermostat->item_id,
            'claimant_id' => $users['user4@unsika.ac.id']->user_id,
            'lost_item_id' => null,
            'proof_description' => 'ada patahan dibagian bawah thermostat',
            'proof_image' => null,
            'status' => 'pending',
        ]);
    }
}
