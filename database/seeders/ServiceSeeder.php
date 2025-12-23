<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->truncate();

        $services = [
            [
                'title' => 'Konstruksi Gedung Perkantoran',
                'slug' => 'konstruksi-gedung-perkantoran',
                'excerpt' => 'Layanan pembangunan BG002: Konstruksi Gedung Perkantoran.',
                'content' => 'Maiza Gandes Iswara memiliki ijin kegiatan Konstruksi Gedung Perkantoran dengan kualifikasi Umum sesuai dengan KBLI 41012 yang diakui LPJK Kementerian Pekerjaan Umum (PU). Kami menyediakan jasa konstruksi gedung perkantoran yang modern, efisien, dan sesuai standar keselamatan.',
                'image' => 'images/services/office.jpg',
            ],
            [
                'title' => 'Bangunan Sipil Jalan',
                'slug' => 'bangunan-sipil-jalan',
                'excerpt' => 'Pelayanan Konstruksi BS001: Bangunan Sipil Jalan.',
                'content' => 'Maiza Gandes Iswara memiliki ijin kegiatan Bangunan Sipil Jalan dengan kualifikasi Umum sesuai dengan KBLI 42101 yang disertifikasi LPJK Kementerian Pekerjaan Umum (PU). Layanan ini mencakup pembangunan jalan raya, jalan lingkungan, dan infrastruktur terkait lainnya dengan kualitas aspal dan beton terbaik.',
                'image' => 'images/services/road.jpg',
            ],
            [
                'title' => 'Konstruksi Jaringan Irigasi dan Drainase',
                'slug' => 'konstruksi-jaringan-irigasi-dan-drainase',
                'excerpt' => 'Pelayanan Konstruksi BS004: Konstruksi Jaringan Irigasi dan Drainase.',
                'content' => 'Maiza Gandes Iswara memiliki ijin kegiatan Konstruksi Jaringan Irigasi dan Drainase dengan kualifikasi Umum sesuai dengan KBLI 42201 yang disertifikasi LPJK Kementerian Pekerjaan Umum (PU). Kami membangun sistem irigasi yang efisien untuk mendukung pertanian dan pengelolaan air.',
                'image' => 'images/services/irrigation.jpg',
            ],
            [
                'title' => 'Konstruksi Bangunan Sipil Pengolahan Air Bersih',
                'slug' => 'konstruksi-bangunan-sipil-pengolahan-air-bersih',
                'excerpt' => 'Jasa Konstruksi BS005: Konstruksi Bangunan Sipil Pengolahan Air Bersih.',
                'content' => 'Maiza Gandes Iswara memiliki ijin kegiatan Konstruksi Bangunan Sipil Pengolahan Air Bersih dengan kualifikasi Umum sesuai dengan KBLI 42202 yang terdaftar di LPJK Kementerian Pekerjaan Umum (PU). Kami menyediakan solusi instalasi pengolahan air bersih yang higienis dan berkelanjutan.',
                'image' => 'images/services/water.jpg',
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->insert(array_merge($service, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
