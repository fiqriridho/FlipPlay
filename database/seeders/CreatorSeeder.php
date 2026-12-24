<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Creator FlipPlay',
            'email' => 'creator@gmail.com',
            'password' => '123456',
            'role' => 'creator',
        ]);
    }
}
