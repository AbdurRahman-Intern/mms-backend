<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AppSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::create([
            'name' => 'Ahmad',
            'email' => 'ahmad@gmail.com',
            'password' => 11111111,
            'role' => 'super_admin'
        ]);
        $user->assignRole('super_admin');
        // AppSetting::create([
        //     'min_booking_length' => 1,
        //     'max_booking_length' => 5,
        //     'max_guests_per_booking' => 10,
        //     'breakfast_price' => 150.45
        // ]);

        // $this->call([CabinSeeder::class]);
    }
}
