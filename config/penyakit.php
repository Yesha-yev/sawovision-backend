<?php

/*
 | Informasi penyakit untuk halaman hasil klasifikasi.
 | Kunci HARUS sama persis dengan nama kelas dari layanan Flask (CLASS_NAMES di cnn_service/app.py).
 | Jika 'penyebab' dikosongkan (null), baris Penyebab disembunyikan di halaman hasil.
 | Setelah mengubah teks, jalankan: php artisan config:clear
 */

return [

    'Anthracnose' => [
        'keterangan' => 'Antraknosa merupakan penyakit pada buah sawo yang ditandai dengan munculnya bercak berwarna gelap atau kehitaman pada permukaan buah. Bercak tersebut dapat berkembang menjadi bagian yang cekung dan menyebabkan kerusakan buah.',
        'deskripsi' => 'Antraknosa adalah penyakit tanaman yang disebabkan oleh infeksi jamur dari kelompok Colletotrichum. Pada buah sawo, penyakit ini dapat menyebabkan terbentuknya bercak gelap atau hitam yang semakin meluas dan membentuk lesi cekung pada permukaan buah. Infeksi dapat menurunkan kualitas buah, terutama pada kondisi lingkungan yang lembap.',
        'penyebab' => 'Infeksi jamur Colletotrichum spp., termasuk Colletotrichum gloeosporioides.',
        'gejala' => 'Muncul bercak gelap atau hitam pada permukaan buah yang dapat berkembang menjadi lesi cekung dan pembusukan.',
        'rekomendasi' => [
            'Pisahkan buah yang menunjukkan gejala antraknosa dari buah yang sehat agar tidak bercampur selama penyimpanan.',
            'Kumpulkan dan musnahkan buah serta bagian tanaman yang terinfeksi untuk mengurangi sumber penyebaran penyakit.',
            'Lakukan pemangkasan pada ranting yang terinfeksi dan jaga kebersihan area kebun.',
            'Bungkus buah pada pohon menggunakan kantong kertas sekitar 15 hari sebelum panen untuk membantu melindungi buah.',
            'Hindari luka atau benturan pada buah selama pemanenan dan pengangkutan.',
        ],
    ],

    'Bacterial Rot' => [
        'keterangan' => 'Bacterial Rot menunjukkan kondisi buah mengalami pembusukan, ditandai dengan perubahan warna dan bagian buah yang tampak basah atau lunak.',
        'deskripsi' => 'Pembusukan buah dapat ditandai dengan munculnya bagian yang tampak berair, perubahan warna menjadi kecokelatan, dan kerusakan jaringan yang dapat meluas ke bagian buah lainnya. Kondisi pembusukan dapat menurunkan kualitas buah dan membuatnya tidak layak dikonsumsi.',
        'penyebab' => 'Sering berasal dari kelompok bakteri seperti Pectobacterium, Dickeya, atau Pseudomonas yang masuk melalui luka (akibat serangga, benturan saat panen, atau pemangkasan) maupun lubang alami pada jaringan tanaman.',
        'gejala' => 'Bagian buah menjadi berair, lunak, berubah warna menjadi cokelat atau gelap, kemudian mengalami pembusukan.',
        'rekomendasi' => [
            'Pisahkan dan singkirkan buah yang telah membusuk agar tidak bercampur dengan buah sehat.',
            'Hindari luka, memar, dan kerusakan pada buah saat pemanenan maupun pengangkutan.',
            'Lakukan pemanenan ketika kondisi buah dan lingkungan relatif kering.',
            'Gunakan wadah penyimpanan yang bersih dan kering.',
            'Simpan buah pada kondisi suhu dan kelembapan yang sesuai serta hindari terbentuknya embun pada permukaan buah.',
        ],
    ],

    'Healthy' => [
        'keterangan' => 'Buah sawo terlihat dalam kondisi baik, tidak menunjukkan bercak penyakit, tidak ada bagian yang membusuk, dan tidak ada kerusakan yang terlihat pada permukaannya.',
        'deskripsi' => 'Buah sawo yang sehat umumnya memiliki kulit berwarna cokelat dengan permukaan agak kasar atau bertekstur. Bagian daging buah yang matang memiliki tekstur lembut dan warna kuning hingga cokelat kemerahan. Buah sehat tidak menunjukkan gejala kerusakan atau pembusukan.',
        'penyebab' => null,
        'gejala' => 'Kulit buah mulus, warna dan tekstur normal.',
        'rekomendasi' => [
            'Pertahankan kondisi buah dengan melakukan perawatan dan pemeliharaan tanaman secara rutin.',
            'Panen buah menggunakan alat yang sesuai dan hindari menjatuhkan buah ke tanah.',
            'Letakkan buah yang sudah dipanen di tempat teduh dan gunakan wadah yang bersih serta kering.',
            'Hindari benturan dan luka pada permukaan buah selama penyimpanan dan pengangkutan.',
            'Pisahkan buah yang mengalami kerusakan mekanis atau menunjukkan gejala penyakit.',
        ],
    ],

    'Sap Bleeding' => [
        'keterangan' => 'Sap Bleeding merupakan kondisi yang berkaitan dengan keluarnya getah putih atau lateks dari jaringan tanaman sawo. Pengeluaran getah dapat terjadi akibat luka atau kerusakan pada bagian tanaman.',
        'deskripsi' => 'Tanaman sawo secara alami mengandung getah putih atau lateks pada jaringan tanamannya. Getah dapat keluar dari tangkai buah ketika buah dilepaskan dari pohon, maupun dari kulit batang dan cabang ketika mengalami luka. Pada kondisi tertentu, keluarnya getah secara terus-menerus melalui retakan kulit batang dapat berkaitan dengan kerusakan jaringan atau infeksi.',
        'penyebab' => 'Pengeluaran getah pada sawo tidak selalu menunjukkan penyakit karena lateks memang merupakan bagian alami dari tanaman sawo. Namun jika getah yang keluar berlebihan, paling mungkin disebabkan oleh serangan lalat buah atau serangan kumbang Conotrachelus.',
        'gejala' => 'Getah putih menetes atau mengering di kulit, biasanya di titik tusukan. Pada serangan lalat buah, buah keriput, busuk, dan gugur.',
        'rekomendasi' => [
            'Periksa kematangan buah sebelum dipanen karena buah yang matang memiliki aliran lateks yang lebih sedikit ketika dilepaskan dari pohon.',
            'Lakukan pemanenan secara hati-hati agar tidak menimbulkan luka tambahan pada buah.',
            'Apabila getah keluar dari bagian tangkai setelah panen, biarkan getah mengalir dan mengering sebelum buah ditangani lebih lanjut.',
            'Pisahkan buah yang mengalami kerusakan atau pengeluaran getah berlebihan untuk diperiksa lebih lanjut.',
            'Jaga sanitasi kebun, panen sebelum buah terlalu matang, dan kumpulkan buah jatuh.',
        ],
    ],

];
