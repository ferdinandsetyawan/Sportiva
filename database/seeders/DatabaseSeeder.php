<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            // TODO (Orang 2): Tambahkan CategorySeeder, FacilitySeeder, dan ScheduleSeeder di sini.
            // TODO (Orang 3): Tambahkan BookingSeeder dan TransactionSeeder di sini.
            // TODO (Orang 4): Tambahkan ReviewSeeder di sini.
        ]);
    }
}
