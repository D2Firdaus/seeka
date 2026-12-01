<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@unsika.ac.id']);
        $admin->forceFill([
            'name' => 'Admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();

        $admin2 = User::firstOrNew(['email' => 'admin2@unsika.ac.id']);
        $admin2->forceFill([
            'name' => 'Admin 2',
            'password' => Hash::make('admin2'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();

        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrNew(['email' => "user{$i}@unsika.ac.id"]);
            $user->forceFill([
                'name' => "User {$i}",
                'password' => Hash::make("user{$i}"),
                'role' => 'user',
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
