<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Isaac Ferreira Oliveira',
            'email' => 'isaac@gmail.com',
            'password' => 'isaac123'
        ]);
    }
}
