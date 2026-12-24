<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Fiqri',
            'email' => 'fiqri@gmail.com',
        ]);

        Media::create([
            'title' => 'Inception',
            'type' => 'film',
            'genre' => 'Sci-Fi',
            'duration' => 148,
        ]);

        Media::create([
            'title' => "Frieren: Beyond Journey's End",
            'type' => 'anime',
            'genre' => 'Adventure',
            'episodes' => 28,
        ]);

        $this->call(CreatorSeeder::class);
    }
}
