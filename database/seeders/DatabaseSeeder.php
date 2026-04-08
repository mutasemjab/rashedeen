<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            PermissionSeeder::class,
            SheikhSeeder::class,
            AdhkarCategorySeeder::class,
            AdhkarSeeder::class,
            SermonSeeder::class,
            LessonCategorySeeder::class,
            LessonSeeder::class,
            CompetitionSeeder::class,
        ]);
    }
}
