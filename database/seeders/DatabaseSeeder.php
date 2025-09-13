<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Exercise;
use App\Models\MotivationalQuote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user if it doesn't exist
        if (!User::where('email', 'admin@ocdcare.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@ocdcare.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }

        // Create regular user if it doesn't exist
        if (!User::where('email', 'user@ocdcare.com')->exists()) {
            User::create([
                'name' => 'Test User',
                'email' => 'user@ocdcare.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }

        // Create exercises if they don't exist
        if (!Exercise::where('title', 'Pernapasan Dalam')->exists()) {
            Exercise::create([
                'title' => 'Pernapasan Dalam',
                'description' => 'Latihan pernapasan dalam untuk mengurangi kecemasan',
                'type' => 'breathing',
                'steps' => json_encode([
                    'Duduk atau berbaring dengan nyaman',
                    'Tempatkan satu tangan di dada dan tangan lainnya di perut',
                    'Tarik napas perlahan melalui hidung selama 4 hitungan',
                    'Tahan napas selama 2 hitungan',
                    'Buang napas perlahan melalui mulut selama 6 hitungan',
                    'Ulangi selama 5-10 menit'
                ]),
                'duration_minutes' => 5,
                'recommended_for' => json_encode(['anxiety', 'stress']),
                'is_active' => true
            ]);
        }

        if (!Exercise::where('title', 'Mindfulness Meditation')->exists()) {
            Exercise::create([
                'title' => 'Mindfulness Meditation',
                'description' => 'Meditasi kesadaran untuk fokus pada saat ini',
                'type' => 'mindfulness',
                'steps' => json_encode([
                    'Cari posisi duduk yang nyaman',
                    'Tutup mata dan fokus pada pernapasan',
                    'Perhatikan sensasi tubuh tanpa penilaian',
                    'Jika pikiran mengembara, kembali fokus ke napas',
                    'Lanjutkan selama waktu yang ditentukan'
                ]),
                'duration_minutes' => 10,
                'audio_guide' => 'meditation-guide.mp3',
                'recommended_for' => json_encode(['rumination', 'anxiety']),
                'is_active' => true
            ]);
        }

        // Create motivational quotes if they don't exist
        if (!MotivationalQuote::where('quote', 'Pemulihan bukanlah tentang menjadi sempurna, tetapi tentang menjadi lebih baik dari hari sebelumnya')->exists()) {
            MotivationalQuote::create([
                'quote' => 'Pemulihan bukanlah tentang menjadi sempurna, tetapi tentang menjadi lebih baik dari hari sebelumnya',
                'author' => 'Anonymous',
                'is_active' => true
            ]);
        }

        if (!MotivationalQuote::where('quote', 'Langkah kecil setiap hari membawa perubahan besar seiring waktu')->exists()) {
            MotivationalQuote::create([
                'quote' => 'Langkah kecil setiap hari membawa perubahan besar seiring waktu',
                'author' => 'Anonymous',
                'is_active' => true
            ]);
        }

        // Create articles if they don't exist
        if (!Article::where('title', 'Memahami OCD: Gejala dan Jenisnya')->exists()) {
            Article::create([
                'title' => 'Memahami OCD: Gejala dan Jenisnya',
                'summary' => 'Artikel pengenalan tentang OCD dan berbagai jenisnya',
                'content' => 'OCD (Obsessive Compulsive Disorder) adalah gangguan mental yang ditandai dengan pikiran obsesif dan perilaku kompulsif...',
                'category' => 'ocd_info',
                'is_published' => true
            ]);
        }

        if (!Article::where('title', '5 Strategi Mengatasi Kecemasan OCD')->exists()) {
            Article::create([
                'title' => '5 Strategi Mengatasi Kecemasan OCD',
                'summary' => 'Tips praktis untuk mengelola kecemasan yang terkait dengan OCD',
                'content' => 'Kecemasan adalah bagian utama dari OCD. Berikut adalah beberapa strategi yang dapat membantu mengelolanya...',
                'category' => 'anxiety_management',
                'is_published' => true
            ]);
        }
    }
}