<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('blogs')->truncate();

        $blogs = [
            [
                'title' => 'Pentingnya K3 dalam Konstruksi',
                'category' => 'Safety',
                'image' => 'images/blog/blog1.jpg',
                'excerpt' => 'Keselamatan dan Kesehatan Kerja (K3) adalah aspek vital dalam setiap proyek konstruksi.',
                'content' => 'Penerapan K3 yang ketat tidak hanya melindungi pekerja tetapi juga meningkatkan efisiensi proyek. Maiza Gandes Iswara berkomitmen penuh pada standar ISO 45001.',
            ],
            [
                'title' => 'Tren Konstruksi Ramah Lingkungan',
                'category' => 'Innovation',
                'image' => 'images/blog/blog2.jpg',
                'excerpt' => 'Konstruksi hijau semakin diminati untuk keberlanjutan masa depan.',
                'content' => 'Penggunaan material daur ulang dan desain hemat energi menjadi fokus utama dalam proyek-proyek modern kami.',
            ],
            [
                'title' => 'Mengenal Kualitas Aspal Terbaik',
                'category' => 'Material',
                'image' => 'images/blog/blog3.jpg',
                'excerpt' => 'Memilih jenis aspal yang tepat sangat menentukan ketahanan jalan.',
                'content' => 'Aspal hotmix dan beton rigid memiliki keunggulannya masing-masing tergantung pada beban lalu lintas dan kondisi tanah.',
            ],
        ];

        foreach ($blogs as $blog) {
            DB::table('blogs')->insert(array_merge($blog, [
                'slug' => Str::slug($blog['title']),
                'comments_count' => rand(0, 50),
                'views' => rand(100, 5000),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
