<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('testimonials')->truncate();

        $testimonials = [
            [
                'name' => 'Dinas Pekerjaan Umum',
                'role' => 'Government',
                'image' => 'images/testimonials/client1.jpg',
                'content' => 'Pengerjaan sangat rapi dan tepat waktu. Profesionalisme tim Maiza Gandes Iswara luar biasa.',
                'rating' => 5,
            ],
            [
                'name' => 'PT. Swasta Jaya',
                'role' => 'Private Client',
                'image' => 'images/testimonials/client2.jpg',
                'content' => 'Solusi konstruksi yang diberikan sangat efektif dan efisien. Sangat puas dengan hasilnya.',
                'rating' => 5,
            ],
            [
                'name' => 'Kelompok Tani Makmur',
                'role' => 'Community',
                'image' => 'images/testimonials/client3.jpg',
                'content' => 'Saluran irigasi yang dibangun sangat membantu perairan sawah kami. Terima kasih!',
                'rating' => 4,
            ],
        ];

        foreach ($testimonials as $testi) {
            DB::table('testimonials')->insert(array_merge($testi, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
