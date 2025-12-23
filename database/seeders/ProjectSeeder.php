<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->truncate();

        $projects = [
            [
                'title' => 'Pembangunan Gedung Kantor Dinas X',
                'category' => 'Konstruksi Gedung',
                'image' => 'images/projects/project1.jpg',
                'overview' => 'Pembangunan gedung kantor 5 lantai untuk Dinas X di Kota Palembang.',
                'challenge' => 'Lahan sempit dan kebutuhan struktur tahan gempa.',
                'solution' => 'Menggunakan pondasi dalam dan struktur beton bertulang grade tinggi.',
                'project_date' => '2023-01-15',
            ],
            [
                'title' => 'Peningkatan Jalan Raya Y',
                'category' => 'Jalan Raya',
                'image' => 'images/projects/project2.jpg',
                'overview' => 'Pengaspalan ulang dan pelebaran jalan raya Y sepanjang 5KM.',
                'challenge' => 'Lalu lintas padat selama pengerjaan.',
                'solution' => 'Pengerjaan dilakukan bertahap dan malam hari untuk meminimalisir kemacetan.',
                'project_date' => '2023-06-20',
            ],
            [
                'title' => 'Irigasi Desa Z',
                'category' => 'Irigasi',
                'image' => 'images/projects/project3.jpg',
                'overview' => 'Pembangunan saluran irigasi sekunder untuk mengairi 100 hektar sawah.',
                'challenge' => 'Kontur tanah yang tidak rata.',
                'solution' => 'Desain saluran mengikuti kontur alam dengan terjunan air yang sesuai.',
                'project_date' => '2024-03-10',
            ],
            [
                'title' => 'Instalasi Pengolahan Air Bersih W',
                'category' => 'Air Bersih',
                'image' => 'images/projects/project4.jpg',
                'overview' => 'Pembangunan WTP kapasitas 50 liter/detik untuk kecamatan W.',
                'challenge' => 'Sumber air baku keruh.',
                'solution' => 'Sistem filtrasi bertingkat dengan teknologi modern.',
                'project_date' => '2024-08-05',
            ],
        ];

        foreach ($projects as $project) {
            DB::table('projects')->insert(array_merge($project, [
                'slug' => Str::slug($project['title']),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
