<?php

namespace Database\Seeders;

use App;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddLocalTestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (App::environment() === 'local') {
            $user = User::create([
                'email' => 'test@test.com',
                'name' => 'Alfred',
                'password' => bcrypt('password'),
            ]);

            $courses = App\Models\Course::all();
            $user->purchasedCourses()->attach($courses);
        }
    }
}
