<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            FacilitySeeder::class,
            ScheduleSeeder::class,
            // TODO (Orang 3): Tambahkan BookingSeeder dan TransactionSeeder di sini.
            // TODO (Orang 4): Tambahkan ReviewSeeder di sini.
        ]);
    }
}
