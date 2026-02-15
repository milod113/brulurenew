<?php

namespace Database\Seeders;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
// Run `php artisan make:seeder UserSeeder` if you don't have it.

public function run()
{
    // Assigning the role 'doctor' to a user manually
    User::create([
        'name' => 'Dr. John Doe',
        'email' => 'doctor@example.com',
        'password' => bcrypt('12341234'),
        'role' => 'doctor',
    ]);
}

}
