<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            ClasseSeeder::class,
            ScheduleSeeder::class,
            ReportSeeder::class,
            CahierTexteSeeder::class,
        ]);
    }
}
