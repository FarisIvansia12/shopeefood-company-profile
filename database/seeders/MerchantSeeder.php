<?php

namespace Database\Seeders;

use App\Models\Merchant;
use Illuminate\Database\Seeder;

class MerchantSeeder extends Seeder
{
    public function run(): void
    {
        $merchants = [
            [
                'name' => 'Warung Nasi Sedap Rasa',
                'slug' => 'warung-nasi-sedap-rasa',
                'category' => 'Nasi & Lauk',
                'description' => 'Warung demonstrasi yang menyajikan nasi putih dengan ayam goreng, lalapan, dan sambal. Dipakai sebagai contoh merchant makanan berat untuk makan siang.',
                'address' => 'Jl. Contoh Raya No. 1, Kota Contoh',
                'opening_hours' => '07.00 - 21.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/merchants/nasi-ayam-goreng.svg',
            ],
            [
                'name' => 'Mie Kuah Hangat Kita',
                'slug' => 'mie-kuah-hangat-kita',
                'category' => 'Mie & Bakmi',
                'description' => 'Mie kuah dengan topping telur, sayuran, dan irisan daun bawang. Dipakai sebagai contoh merchant mie dan bakmi pada data demonstrasi.',
                'address' => 'Jl. Contoh Raya No. 2, Kota Contoh',
                'opening_hours' => '10.00 - 22.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/merchants/mie-kuah.svg',
            ],
            [
                'name' => 'Kopi Teduh Senja',
                'slug' => 'kopi-teduh-senja',
                'category' => 'Kopi & Minuman',
                'description' => 'Kedai kopi contoh dengan menu kopi susu dan minuman hangat. Menggambarkan merchant minuman yang ramai pada sore hingga malam hari.',
                'address' => 'Jl. Contoh Raya No. 3, Kota Contoh',
                'opening_hours' => '08.00 - 23.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/merchants/kopi-susu.svg',
            ],
            [
                'name' => 'Es Teh Segar Jaya',
                'slug' => 'es-teh-segar-jaya',
                'category' => 'Minuman',
                'description' => 'Gerai minuman contoh dengan es teh segar dan irisan lemon. Menggambarkan merchant minuman dingin berukuran kecil.',
                'address' => 'Jl. Contoh Raya No. 4, Kota Contoh',
                'opening_hours' => '09.00 - 21.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/merchants/es-teh-lemon.svg',
            ],
            [
                'name' => 'Sate Bakar Arang',
                'slug' => 'sate-bakar-arang',
                'category' => 'Sate',
                'description' => 'Sate ayam bakar dengan bumbu kacang dan irisan bawang. Menggambarkan merchant makan malam yang buka mulai sore hari.',
                'address' => 'Jl. Contoh Raya No. 5, Kota Contoh',
                'opening_hours' => '16.00 - 23.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/merchants/sate-ayam.svg',
            ],
            [
                'name' => 'Roti Hangat Bakery',
                'slug' => 'roti-hangat-bakery',
                'category' => 'Roti & Kue',
                'description' => 'Toko roti contoh dengan croissant dan roti manis yang dipanggang setiap hari. Menggambarkan merchant roti dan kue.',
                'address' => 'Jl. Contoh Raya No. 6, Kota Contoh',
                'opening_hours' => '06.00 - 20.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/merchants/croissant.svg',
            ],
            [
                'name' => 'Bakso Kuah Bening',
                'slug' => 'bakso-kuah-bening',
                'category' => 'Bakso & Soto',
                'description' => 'Bakso sapi dengan kuah bening, sayuran, dan bawang goreng. Menggambarkan merchant makanan berkuah.',
                'address' => 'Jl. Contoh Raya No. 7, Kota Contoh',
                'opening_hours' => '09.00 - 21.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/merchants/bakso.svg',
            ],
            [
                'name' => 'Ayam Geprek Pedas Mantap',
                'slug' => 'ayam-geprek-pedas-mantap',
                'category' => 'Ayam & Bebek',
                'description' => 'Ayam goreng yang digeprek dengan sambal cabai segar, disajikan bersama nasi dan lalapan. Contoh merchant ayam untuk pelanggan yang menyukai rasa pedas.',
                'address' => 'Jl. Contoh Raya No. 8, Kota Contoh',
                'opening_hours' => '10.00 - 22.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/merchants/ayam-geprek.svg',
            ],
            [
                'name' => 'Burger Sudut Kota',
                'slug' => 'burger-sudut-kota',
                'category' => 'Cepat Saji',
                'description' => 'Burger dengan roti wijen, daging panggang, keju, dan sayuran segar. Menggambarkan merchant makanan cepat saji.',
                'address' => 'Jl. Contoh Raya No. 9, Kota Contoh',
                'opening_hours' => '10.00 - 23.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/merchants/burger.svg',
            ],
            [
                'name' => 'Pizza Potong Hangat',
                'slug' => 'pizza-potong-hangat',
                'category' => 'Western',
                'description' => 'Pizza yang dijual per potong dengan topping keju, sosis sapi, dan daun basil. Contoh merchant makanan gaya barat dengan porsi praktis.',
                'address' => 'Jl. Contoh Raya No. 10, Kota Contoh',
                'opening_hours' => '11.00 - 22.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/merchants/pizza.svg',
            ],
            [
                'name' => 'Dimsum Kukus Pagi',
                'slug' => 'dimsum-kukus-pagi',
                'category' => 'Dimsum',
                'description' => 'Aneka dimsum kukus yang disajikan dalam keranjang bambu. Menggambarkan merchant camilan dan sarapan.',
                'address' => 'Jl. Contoh Raya No. 11, Kota Contoh',
                'opening_hours' => '07.00 - 20.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/merchants/dimsum.svg',
            ],
            [
                'name' => 'Martabak Manis Legit',
                'slug' => 'martabak-manis-legit',
                'category' => 'Jajanan',
                'description' => 'Martabak manis dengan taburan cokelat dan susu kental manis. Menggambarkan merchant jajanan malam hari.',
                'address' => 'Jl. Contoh Raya No. 12, Kota Contoh',
                'opening_hours' => '16.00 - 24.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/merchants/martabak.svg',
            ],
            [
                'name' => 'Mie Gacoan',
                'slug' => 'mie-gacoan',
                'category' => 'Mie & Dimsum',
                'description' => 'Jaringan restoran dengan menu mi pedas dan dimsum. Entri ini adalah ringkasan umum, bukan profil cabang tertentu.',
                'address' => 'Alamat berbeda menurut cabang; cek aplikasi ShopeeFood untuk lokasi yang tersedia.',
                'opening_hours' => 'Jam operasional berbeda menurut cabang.',
                'price_range' => null,
                'image' => 'images/merchants/mie-kuah.svg',
            ],
        ];

        $menuItems = [
            'warung-nasi-sedap-rasa' => [
                ['name' => 'Nasi Ayam Goreng', 'description' => 'Nasi, ayam goreng, lalapan, dan sambal.', 'price' => 22000],
                ['name' => 'Nasi Tempe Penyet', 'description' => 'Nasi putih, tempe penyet, dan sambal.', 'price' => 15000],
            ],
            'mie-kuah-hangat-kita' => [
                ['name' => 'Mie Kuah Telur', 'description' => 'Mie kuah dengan telur dan sayuran.', 'price' => 16000],
                ['name' => 'Mie Kuah Komplit', 'description' => 'Mie kuah dengan telur dan topping tambahan.', 'price' => 21000],
            ],
            'kopi-teduh-senja' => [
                ['name' => 'Kopi Susu Senja', 'description' => 'Kopi susu khas kedai.', 'price' => 18000],
                ['name' => 'Americano', 'description' => 'Kopi hitam tanpa susu.', 'price' => 15000],
            ],
            'es-teh-segar-jaya' => [
                ['name' => 'Es Teh Lemon', 'description' => 'Teh dingin dengan lemon.', 'price' => 10000],
                ['name' => 'Es Teh Original', 'description' => 'Teh manis dingin.', 'price' => 7000],
            ],
            'sate-bakar-arang' => [
                ['name' => 'Sate Ayam', 'description' => 'Sate ayam dengan bumbu kacang.', 'price' => 25000],
                ['name' => 'Sate Ayam + Nasi', 'description' => 'Sate ayam, bumbu kacang, dan nasi.', 'price' => 32000],
            ],
            'roti-hangat-bakery' => [
                ['name' => 'Croissant Butter', 'description' => 'Croissant renyah dengan butter.', 'price' => 18000],
                ['name' => 'Roti Cokelat', 'description' => 'Roti manis dengan isian cokelat.', 'price' => 12000],
            ],
            'bakso-kuah-bening' => [
                ['name' => 'Bakso Kuah', 'description' => 'Bakso sapi dengan kuah bening.', 'price' => 18000],
                ['name' => 'Bakso Spesial', 'description' => 'Bakso dengan mi dan sayuran.', 'price' => 25000],
            ],
            'ayam-geprek-pedas-mantap' => [
                ['name' => 'Ayam Geprek', 'description' => 'Ayam geprek dengan sambal dan lalapan.', 'price' => 18000],
                ['name' => 'Paket Ayam Geprek', 'description' => 'Ayam geprek, nasi, dan lalapan.', 'price' => 24000],
            ],
            'burger-sudut-kota' => [
                ['name' => 'Classic Burger', 'description' => 'Burger dengan daging panggang dan sayuran.', 'price' => 28000],
                ['name' => 'Cheese Burger', 'description' => 'Burger dengan keju dan sayuran.', 'price' => 33000],
            ],
            'pizza-potong-hangat' => [
                ['name' => 'Pizza Keju (1 potong)', 'description' => 'Pizza keju dengan basil.', 'price' => 18000],
                ['name' => 'Pizza Sosis (1 potong)', 'description' => 'Pizza dengan topping sosis dan keju.', 'price' => 22000],
            ],
            'dimsum-kukus-pagi' => [
                ['name' => 'Siomay Ayam (4 pcs)', 'description' => 'Siomay ayam kukus.', 'price' => 18000],
                ['name' => 'Dimsum Mix (4 pcs)', 'description' => 'Aneka dimsum kukus.', 'price' => 22000],
            ],
            'martabak-manis-legit' => [
                ['name' => 'Martabak Cokelat', 'description' => 'Martabak manis dengan taburan cokelat.', 'price' => 28000],
                ['name' => 'Martabak Keju Cokelat', 'description' => 'Martabak manis dengan keju dan cokelat.', 'price' => 35000],
            ],
            'mie-gacoan' => [
                ['name' => 'Mie Pedas (menu contoh)', 'description' => 'Contoh menu mi pedas; bukan representasi menu atau harga resmi.', 'price' => 15000],
                ['name' => 'Dimsum (menu contoh)', 'description' => 'Contoh menu dimsum; bukan representasi menu atau harga resmi.', 'price' => 18000],
            ],
        ];

        foreach ($merchants as $merchant) {
            $savedMerchant = Merchant::updateOrCreate(['slug' => $merchant['slug']], $merchant);

            foreach ($menuItems[$merchant['slug']] as $menuItem) {
                $savedMerchant->menuItems()->updateOrCreate(
                    ['name' => $menuItem['name']],
                    $menuItem,
                );
            }
        }
    }
}
