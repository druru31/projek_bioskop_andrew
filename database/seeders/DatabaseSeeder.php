<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. ISI DATA STUDIO (Supaya ada tempat nonton)
        DB::table('studios')->insert([
            ['id' => 1, 'name' => 'Studio 1 (Reguler)', 'capacity' => 40],
            ['id' => 2, 'name' => 'Studio 2 (VIP)', 'capacity' => 20],
            ['id' => 3, 'name' => 'Studio 3 (IMAX)', 'capacity' => 50],
        ]);

        // 2. ISI DATA FILM (Supaya ada yang tampil di Home)
        DB::table('films')->insert([
            [
                'id' => 1,
                'title' => 'Avengers: Endgame',
                'description' => 'Para Avengers yang tersisa harus berkumpul kembali untuk membatalkan tindakan Thanos.',
                'genre' => 'Action, Sci-Fi',
                'duration' => 181,
                'poster' => 'https://image.tmdb.org/t/p/w500/ulzhLuWrPK07P1YkdWQLZnQh1JL.jpg',
                'created_at' => now(),
            ],
            [
                'id' => 2,
                'title' => 'Spider-Man: No Way Home',
                'description' => 'Identitas Spider-Man terungkap, ia meminta bantuan Doctor Strange. Namun mantra menjadi kacau.',
                'genre' => 'Action, Adventure',
                'duration' => 148,
                'poster' => 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4GY0d.jpg',
                'created_at' => now(),
            ],
            [
                'id' => 3,
                'title' => 'Oppenheimer',
                'description' => 'Kisah ilmuwan Amerika J. Robert Oppenheimer dan perannya dalam pengembangan bom atom.',
                'genre' => 'Biography, Drama',
                'duration' => 180,
                'poster' => 'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg',
                'created_at' => now(),
            ],
        ]);

        // 3. ISI JADWAL TAYANG (Supaya tombol "Pesan" bisa diklik)
        $today = Carbon::today();
        
        DB::table('schedules')->insert([
            // Jadwal Avengers di Studio 1 (Hari ini jam 10:00)
            ['film_id' => 1, 'studio_id' => 1, 'start_time' => $today->copy()->setHour(10)->setMinute(0), 'price' => 35000, 'created_at' => now()],
            
            // Jadwal Spiderman di Studio 2 VIP (Hari ini jam 13:00)
            ['film_id' => 2, 'studio_id' => 2, 'start_time' => $today->copy()->setHour(13)->setMinute(0), 'price' => 75000, 'created_at' => now()],
            
            // Jadwal Oppenheimer di Studio 3 IMAX (Hari ini jam 19:00)
            ['film_id' => 3, 'studio_id' => 3, 'start_time' => $today->copy()->setHour(19)->setMinute(0), 'price' => 50000, 'created_at' => now()],
        ]);

        $this->call([
            AdminSeeder::class, 
        ]);
    }
}