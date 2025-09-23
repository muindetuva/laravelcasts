<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AddGivenCoursesSeeder::class);
        $this->call(AddGivenVideoSeeder::class);
        $this->call(AddLocalTestUserSeeder::class);
    }
}
