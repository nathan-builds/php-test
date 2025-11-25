<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Artist;

class ArtistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $artists = [
            ['id' => '550e8400-e29b-41d4-a716-446655440001', 'name' => 'Taylor Swift', 'genre' => 'Pop', 'album_count' => 10, 'popularity_score' => 98],
            ['id' => '550e8400-e29b-41d4-a716-446655440002', 'name' => 'The Beatles', 'genre' => 'Rock', 'album_count' => 13, 'popularity_score' => 100],
            ['id' => '550e8400-e29b-41d4-a716-446655440003', 'name' => 'Drake', 'genre' => 'Hip Hop', 'album_count' => 8, 'popularity_score' => 96],
            ['id' => '550e8400-e29b-41d4-a716-446655440004', 'name' => 'Beyoncé', 'genre' => 'R&B', 'album_count' => 8, 'popularity_score' => 97],
            ['id' => '550e8400-e29b-41d4-a716-446655440005', 'name' => 'Ed Sheeran', 'genre' => 'Pop', 'album_count' => 5, 'popularity_score' => 94],
            ['id' => '550e8400-e29b-41d4-a716-446655440006', 'name' => 'Adele', 'genre' => 'Soul', 'album_count' => 4, 'popularity_score' => 95],
            ['id' => '550e8400-e29b-41d4-a716-446655440007', 'name' => 'Kendrick Lamar', 'genre' => 'Hip Hop', 'album_count' => 5, 'popularity_score' => 93],
            ['id' => '550e8400-e29b-41d4-a716-446655440008', 'name' => 'Billie Eilish', 'genre' => 'Alternative', 'album_count' => 3, 'popularity_score' => 92],
            ['id' => '550e8400-e29b-41d4-a716-446655440009', 'name' => 'The Weeknd', 'genre' => 'R&B', 'album_count' => 5, 'popularity_score' => 95],
            ['id' => '550e8400-e29b-41d4-a716-446655440010', 'name' => 'Ariana Grande', 'genre' => 'Pop', 'album_count' => 6, 'popularity_score' => 91],
        ];

        foreach ($artists as $artist) {
            Artist::create($artist);
        }
    }
}
