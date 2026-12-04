<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Isi Piring Lebih Beragam: Cara Sederhana Menyusun Menu',
                'slug' => 'isi-piring-lebih-beragam',
                'excerpt' => 'Kenali prinsip keberagaman, keseimbangan, kecukupan, dan moderasi saat menyusun pilihan makanan sehari-hari.',
                'content' => <<<'CONTENT'
Menu sehari-hari tidak harus rumit untuk terasa lebih beragam. Organisasi Kesehatan Dunia (WHO) menjelaskan bahwa pola makan sehat bertumpu pada kecukupan, keseimbangan, moderasi, dan keberagaman. Penerapannya dapat disesuaikan dengan kebutuhan, kebiasaan, serta bahan pangan yang tersedia di sekitar.

Saat memilih menu, cobalah memadukan sumber karbohidrat dengan lauk berprotein dan sayuran. Buah dapat menjadi pilihan pelengkap. Mengganti jenis bahan dari waktu ke waktu juga membantu menghadirkan variasi rasa dan tekstur di meja makan.

Tidak ada satu susunan menu yang cocok untuk semua orang. Kebutuhan dapat berbeda karena usia, aktivitas, kondisi kesehatan, alergi, maupun kebiasaan setempat. Untuk kebutuhan medis atau pengaturan diet khusus, konsultasikan pilihan makanan dengan tenaga kesehatan.

Artikel ini merupakan ringkasan edukatif, bukan saran medis. Sumber bacaan: WHO, Healthy diet — https://www.who.int/news-room/fact-sheets/detail/healthy-diet
CONTENT,
                'image' => 'images/menu/nasi-ayam-goreng.jpg',
            ],
            [
                'title' => 'Lima Kebiasaan Dasar Menjaga Keamanan Makanan',
                'slug' => 'lima-kebiasaan-aman-menjaga-makanan',
                'excerpt' => 'Langkah sederhana seperti menjaga kebersihan dan memisahkan bahan mentah membantu membangun kebiasaan penanganan makanan yang lebih aman.',
                'content' => <<<'CONTENT'
Keamanan makanan dimulai dari cara bahan dan makanan ditangani. WHO merangkum lima pesan dasar untuk menjaga makanan tetap aman: jaga kebersihan, pisahkan bahan mentah dan makanan matang, masak hingga benar-benar matang, simpan pada suhu yang aman, serta gunakan air dan bahan baku yang aman.

Kebiasaan tersebut bisa diterapkan di rumah maupun saat menyiapkan pesanan. Cuci tangan dan peralatan yang digunakan, hindari meletakkan makanan matang bersama bahan mentah, dan ikuti petunjuk penyimpanan pada kemasan. Untuk makanan pesan antar, periksa kemasan saat diterima dan simpan atau konsumsi sesuai jenis makanannya.

Jika kondisi makanan atau kemasannya tampak tidak wajar, jangan mengambil risiko untuk mengonsumsinya. Informasi ini bersifat umum; ikuti petunjuk keamanan pangan dari sumber resmi setempat bila tersedia.

Sumber bacaan: WHO, Five keys to safer food manual — https://www.who.int/publications/i/item/9789241594639
CONTENT,
                'image' => 'images/menu/bakso-kuah.jpg',
            ],
        ];

        foreach ($articles as $article) {
            Article::firstOrCreate(
                ['slug' => $article['slug']],
                [
                    ...$article,
                    'published_at' => today()->toDateString(),
                ],
            );
        }

        if (! CompanyProfile::query()->exists()) {
            CompanyProfile::create([
                'name' => 'ShopeeFood',
                'tagline' => 'Layanan pesan-antar makanan melalui aplikasi Shopee.',
                'about' => 'ShopeeFood adalah fitur pesan-antar makanan dalam aplikasi Shopee. Pelanggan dapat memilih makanan dari merchant yang tersedia dan meminta pesanan diantarkan. Profil ringkas ini dibuat untuk keperluan akademik, bukan profil resmi perusahaan; ketersediaan merchant dan layanan dapat berbeda menurut lokasi dan waktu. Sumber informasi: https://www.shopeefood.co.id/',
            ]);
        }
    }
}
