<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Song;

class SongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $songs = [
            // Taylor Swift - 550e8400-e29b-41d4-a716-446655440001
            ['id' => '650e8400-e29b-41d4-a716-446655440001', 'title' => 'Anti-Hero', 'length' => 200, 'artist_id' => '550e8400-e29b-41d4-a716-446655440001'],
            ['id' => '650e8400-e29b-41d4-a716-446655440002', 'title' => 'Shake It Off', 'length' => 219, 'artist_id' => '550e8400-e29b-41d4-a716-446655440001'],
            ['id' => '650e8400-e29b-41d4-a716-446655440003', 'title' => 'Blank Space', 'length' => 231, 'artist_id' => '550e8400-e29b-41d4-a716-446655440001'],
            
            // The Beatles - 550e8400-e29b-41d4-a716-446655440002
            ['id' => '650e8400-e29b-41d4-a716-446655440004', 'title' => 'Let It Be', 'length' => 243, 'artist_id' => '550e8400-e29b-41d4-a716-446655440002'],
            ['id' => '650e8400-e29b-41d4-a716-446655440005', 'title' => 'Hey Jude', 'length' => 431, 'artist_id' => '550e8400-e29b-41d4-a716-446655440002'],
            ['id' => '650e8400-e29b-41d4-a716-446655440006', 'title' => 'Come Together', 'length' => 259, 'artist_id' => '550e8400-e29b-41d4-a716-446655440002'],
            
            // Drake - 550e8400-e29b-41d4-a716-446655440003
            ['id' => '650e8400-e29b-41d4-a716-446655440007', 'title' => 'God\'s Plan', 'length' => 198, 'artist_id' => '550e8400-e29b-41d4-a716-446655440003'],
            ['id' => '650e8400-e29b-41d4-a716-446655440008', 'title' => 'One Dance', 'length' => 173, 'artist_id' => '550e8400-e29b-41d4-a716-446655440003'],
            ['id' => '650e8400-e29b-41d4-a716-446655440009', 'title' => 'Hotline Bling', 'length' => 267, 'artist_id' => '550e8400-e29b-41d4-a716-446655440003'],
            
            // Beyoncé - 550e8400-e29b-41d4-a716-446655440004
            ['id' => '650e8400-e29b-41d4-a716-446655440010', 'title' => 'Halo', 'length' => 261, 'artist_id' => '550e8400-e29b-41d4-a716-446655440004'],
            ['id' => '650e8400-e29b-41d4-a716-446655440011', 'title' => 'Crazy in Love', 'length' => 236, 'artist_id' => '550e8400-e29b-41d4-a716-446655440004'],
            ['id' => '650e8400-e29b-41d4-a716-446655440012', 'title' => 'Single Ladies', 'length' => 193, 'artist_id' => '550e8400-e29b-41d4-a716-446655440004'],
            
            // Ed Sheeran - 550e8400-e29b-41d4-a716-446655440005
            ['id' => '650e8400-e29b-41d4-a716-446655440013', 'title' => 'Shape of You', 'length' => 233, 'artist_id' => '550e8400-e29b-41d4-a716-446655440005'],
            ['id' => '650e8400-e29b-41d4-a716-446655440014', 'title' => 'Perfect', 'length' => 263, 'artist_id' => '550e8400-e29b-41d4-a716-446655440005'],
            ['id' => '650e8400-e29b-41d4-a716-446655440015', 'title' => 'Thinking Out Loud', 'length' => 281, 'artist_id' => '550e8400-e29b-41d4-a716-446655440005'],
            
            // Adele - 550e8400-e29b-41d4-a716-446655440006
            ['id' => '650e8400-e29b-41d4-a716-446655440016', 'title' => 'Hello', 'length' => 295, 'artist_id' => '550e8400-e29b-41d4-a716-446655440006'],
            ['id' => '650e8400-e29b-41d4-a716-446655440017', 'title' => 'Someone Like You', 'length' => 285, 'artist_id' => '550e8400-e29b-41d4-a716-446655440006'],
            ['id' => '650e8400-e29b-41d4-a716-446655440018', 'title' => 'Rolling in the Deep', 'length' => 228, 'artist_id' => '550e8400-e29b-41d4-a716-446655440006'],
            
            // Kendrick Lamar - 550e8400-e29b-41d4-a716-446655440007
            ['id' => '650e8400-e29b-41d4-a716-446655440019', 'title' => 'HUMBLE.', 'length' => 177, 'artist_id' => '550e8400-e29b-41d4-a716-446655440007'],
            ['id' => '650e8400-e29b-41d4-a716-446655440020', 'title' => 'DNA.', 'length' => 185, 'artist_id' => '550e8400-e29b-41d4-a716-446655440007'],
            ['id' => '650e8400-e29b-41d4-a716-446655440021', 'title' => 'Alright', 'length' => 219, 'artist_id' => '550e8400-e29b-41d4-a716-446655440007'],
            
            // Billie Eilish - 550e8400-e29b-41d4-a716-446655440008
            ['id' => '650e8400-e29b-41d4-a716-446655440022', 'title' => 'bad guy', 'length' => 194, 'artist_id' => '550e8400-e29b-41d4-a716-446655440008'],
            ['id' => '650e8400-e29b-41d4-a716-446655440023', 'title' => 'when the party\'s over', 'length' => 196, 'artist_id' => '550e8400-e29b-41d4-a716-446655440008'],
            ['id' => '650e8400-e29b-41d4-a716-446655440024', 'title' => 'Happier Than Ever', 'length' => 298, 'artist_id' => '550e8400-e29b-41d4-a716-446655440008'],
            
            // The Weeknd - 550e8400-e29b-41d4-a716-446655440009
            ['id' => '650e8400-e29b-41d4-a716-446655440025', 'title' => 'Blinding Lights', 'length' => 200, 'artist_id' => '550e8400-e29b-41d4-a716-446655440009'],
            ['id' => '650e8400-e29b-41d4-a716-446655440026', 'title' => 'Starboy', 'length' => 230, 'artist_id' => '550e8400-e29b-41d4-a716-446655440009'],
            ['id' => '650e8400-e29b-41d4-a716-446655440027', 'title' => 'Save Your Tears', 'length' => 215, 'artist_id' => '550e8400-e29b-41d4-a716-446655440009'],
            
            // Ariana Grande - 550e8400-e29b-41d4-a716-446655440010
            ['id' => '650e8400-e29b-41d4-a716-446655440028', 'title' => 'thank u, next', 'length' => 207, 'artist_id' => '550e8400-e29b-41d4-a716-446655440010'],
            ['id' => '650e8400-e29b-41d4-a716-446655440029', 'title' => '7 rings', 'length' => 178, 'artist_id' => '550e8400-e29b-41d4-a716-446655440010'],
            ['id' => '650e8400-e29b-41d4-a716-446655440030', 'title' => 'positions', 'length' => 172, 'artist_id' => '550e8400-e29b-41d4-a716-446655440010'],
        ];

        foreach ($songs as $song) {
            Song::create($song);
        }
    }
}
