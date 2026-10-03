<?php

namespace Database\Seeders;

use App\Models\Disease;
use Illuminate\Database\Seeder;

class DiseaseSeeder extends Seeder
{
    public function run(): void
    {
        $diseases = [
            [
                'name' => 'Anthracnose',
                'description' => 'Penyakit jamur yang menyerang buah sawo, ditandai bercak coklat kehitaman.',
                'symptoms' => 'Bercak coklat kehitaman melingkar pada kulit buah, jaringan buah melunak.',
                'causes' => 'Jamur Colletotrichum sp., berkembang pesat pada kondisi lembap.',
                'recommendations' => [
                    'Pangkas dan buang buah yang terinfeksi untuk mencegah penyebaran.',
                    'Semprot fungisida berbahan aktif tembaga sesuai dosis anjuran.',
                ],
            ],
            [
                'name' => 'Bacterial Rot',
                'description' => 'Pembusukan pada buah sawo akibat infeksi bakteri.',
                'symptoms' => 'Daging buah melunak dan berair, berbau tidak sedap, muncul lendir pada permukaan kulit.',
                'causes' => 'Infeksi bakteri yang masuk lewat luka pada kulit buah, diperparah kelembapan tinggi.',
                'recommendations' => [
                    'Segera pisahkan buah yang terinfeksi dari buah sehat.',
                    'Perbaiki sirkulasi udara di sekitar tanaman untuk mengurangi kelembapan berlebih.',
                ],
            ],
            [
                'name' => 'Healthy',
                'description' => 'Buah sawo dalam kondisi sehat, tidak menunjukkan gejala penyakit.',
                'symptoms' => 'Kulit buah mulus, warna dan tekstur normal.',
                'causes' => '-',
                'recommendations' => ['Lanjutkan perawatan rutin dan pemantauan berkala.'],
            ],
            [
                'name' => 'Sap Bleeding',
                'description' => 'Kondisi keluarnya getah secara berlebihan dari permukaan buah atau batang.',
                'symptoms' => 'Cairan getah merembes keluar dari kulit buah, meninggalkan noda kecoklatan di permukaan.',
                'causes' => 'Luka fisik pada kulit buah atau infeksi jamur/bakteri sekunder yang merusak jaringan.',
                'recommendations' => [
                    'Hindari penanganan buah secara kasar saat panen untuk mencegah luka.',
                    'Bersihkan area yang mengeluarkan getah dan amati perkembangannya.',
                ],
            ],
        ];

        foreach ($diseases as $item) {
            $disease = Disease::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'symptoms' => $item['symptoms'],
                    'causes' => $item['causes'],
                ]
            );

            foreach ($item['recommendations'] as $content) {
                $disease->recommendations()->firstOrCreate(['content' => $content]);
            }
        }
    }
}
