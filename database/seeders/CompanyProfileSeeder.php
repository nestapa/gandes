<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('company_profiles')->truncate();

        DB::table('company_profiles')->insert([
            'header_title' => 'MAIZA GANDES ISWARA',
            'header_content' => 'Partner konstruksi profesional di Kota Palembang yang siap memenuhi kebutuhan Anda dengan layanan berkualitas tinggi.',
            'header_image' => 'images/header-bg.jpg', // Placeholder
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', // Placeholder
            'vision_title' => 'Dedikasi Maiza Gandes Iswara',
            'vision_content' => 'Dengan fokus perusahaan kepada quality, innovation, dan customer service yang excellent, Maiza Gandes Iswara senantiasa berusaha berkembang sebagai leader dalam bidang konstruksi. Kami berharap dapat senantiasa berperan aktif pada konstruksi sarana yang berkesinambungan dan menciptakan manfaat ekstra bagi masyarakat Indonesia.',
            'vision_image' => 'images/vision.jpg', // Placeholder
            'count_project' => '100',
            'count_team' => '20',
            'count_review' => '50',

            'address' => 'Jl. Kaliurang km 10 sq, Sleman, Yogyakarta',
            'email' => 'hello@gandes.id',
            'phone' => '+62 812 3456 7890',
            'open_hours' => 'Senin - Jumat 09.00 - 17.00',
            'map_embed_code' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15814.341512403912!2d110.370529!3d-7.728952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNDMnNDQuMiJTIDExMMKwMjInMTMuOSJF!5e0!3m2!1sen!2sid!4v1634567890123!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
            'footer_description' => 'Kirimkan pertanyaan Anda kapan saja!',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
