<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CelebrityVoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('celebrity_voices')->insert([
            [
                'name' => 'Morgan Freeman',
                'audio' => 'backend/images/p_34872388_972.mp3',
                'image' => 'backend/images/avatar.jpg',
                'type' => 'premium',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'David Attenborough',
                'audio' => 'backend/images/p_34872487_49.mp3',
                'image' => 'backend/images/avatar.jpg',
                'type' => 'free',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Scarlett Johansson',
                'audio' => 'backend/images/p_34872569_116.mp3',
                'image' => 'backend/images/avatar.jpg',
                'type' => 'premium',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
