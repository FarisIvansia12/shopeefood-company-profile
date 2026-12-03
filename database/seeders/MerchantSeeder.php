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
                'description' => 'Warung dengan sajian nasi putih, ayam goreng, lalapan, dan sambal. Pilihan menu makan berat untuk makan siang.',
                'address' => 'Jl. Kuliner Utama No. 1, Kota Simulasi',
                'opening_hours' => '07.00 - 21.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/menu/nasi-ayam-goreng.jpg',
            ],
            [
                'name' => 'Mie Kuah Hangat Kita',
                'slug' => 'mie-kuah-hangat-kita',
                'category' => 'Mie & Bakmi',
                'description' => 'Mie kuah dengan topping telur, sayuran, dan irisan daun bawang. Pilihan mi dan bakmi hangat untuk dinikmati kapan saja.',
                'address' => 'Jl. Kuliner Utama No. 2, Kota Simulasi',
                'opening_hours' => '10.00 - 22.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/menu/mie-kuah-telur.jpg',
            ],
            [
                'name' => 'Kopi Teduh Senja',
                'slug' => 'kopi-teduh-senja',
                'category' => 'Kopi & Minuman',
                'description' => 'Kedai kopi dengan menu kopi susu dan minuman hangat. Suasana ramai pada sore hingga malam hari.',
                'address' => 'Jl. Kuliner Utama No. 3, Kota Simulasi',
                'opening_hours' => '08.00 - 23.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/menu/kopi-susu-senja.jpg',
            ],
            [
                'name' => 'Es Teh Segar Jaya',
                'slug' => 'es-teh-segar-jaya',
                'category' => 'Minuman',
                'description' => 'Gerai minuman dengan es teh segar dan irisan lemon. Pilihan minuman dingin untuk menemani aktivitas.',
                'address' => 'Jl. Kuliner Utama No. 4, Kota Simulasi',
                'opening_hours' => '09.00 - 21.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/menu/es-teh-lemon.jpg',
            ],
            [
                'name' => 'Sate Bakar Arang',
                'slug' => 'sate-bakar-arang',
                'category' => 'Sate',
                'description' => 'Sate ayam bakar dengan bumbu kacang dan irisan bawang. Disajikan hangat sebagai pilihan makan malam.',
                'address' => 'Jl. Kuliner Utama No. 5, Kota Simulasi',
                'opening_hours' => '16.00 - 23.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/menu/sate-ayam.jpg',
            ],
            [
                'name' => 'Roti Hangat Bakery',
                'slug' => 'roti-hangat-bakery',
                'category' => 'Roti & Kue',
                'description' => 'Toko roti dengan croissant dan roti manis yang dipanggang setiap hari. Menyajikan pilihan roti dan kue.',
                'address' => 'Jl. Kuliner Utama No. 6, Kota Simulasi',
                'opening_hours' => '06.00 - 20.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/menu/croissant-butter.jpg',
            ],
            [
                'name' => 'Bakso Kuah Bening',
                'slug' => 'bakso-kuah-bening',
                'category' => 'Bakso & Soto',
                'description' => 'Bakso sapi dengan kuah bening, sayuran, dan bawang goreng. Cocok dinikmati hangat.',
                'address' => 'Jl. Kuliner Utama No. 7, Kota Simulasi',
                'opening_hours' => '09.00 - 21.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/menu/bakso-kuah.jpg',
            ],
            [
                'name' => 'Ayam Geprek Pedas Mantap',
                'slug' => 'ayam-geprek-pedas-mantap',
                'category' => 'Ayam & Bebek',
                'description' => 'Ayam goreng yang digeprek dengan sambal cabai segar, disajikan bersama nasi dan lalapan. Pilihan ayam pedas untuk penggemar rasa pedas.',
                'address' => 'Jl. Kuliner Utama No. 8, Kota Simulasi',
                'opening_hours' => '10.00 - 22.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/menu/ayam-geprek.jpg',
            ],
            [
                'name' => 'Burger Sudut Kota',
                'slug' => 'burger-sudut-kota',
                'category' => 'Cepat Saji',
                'description' => 'Burger dengan roti wijen, daging panggang, keju, dan sayuran segar.',
                'address' => 'Jl. Kuliner Utama No. 9, Kota Simulasi',
                'opening_hours' => '10.00 - 23.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/menu/classic-burger.jpg',
            ],
            [
                'name' => 'Pizza Potong Hangat',
                'slug' => 'pizza-potong-hangat',
                'category' => 'Western',
                'description' => 'Pizza yang dijual per potong dengan topping keju, sosis sapi, dan daun basil. Pilihan makanan gaya Barat dengan porsi praktis.',
                'address' => 'Jl. Kuliner Utama No. 10, Kota Simulasi',
                'opening_hours' => '11.00 - 22.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/menu/pizza-keju.jpg',
            ],
            [
                'name' => 'Dimsum Kukus Pagi',
                'slug' => 'dimsum-kukus-pagi',
                'category' => 'Dimsum',
                'description' => 'Aneka dimsum kukus yang disajikan dalam keranjang bambu. Pilihan camilan dan sarapan.',
                'address' => 'Jl. Kuliner Utama No. 11, Kota Simulasi',
                'opening_hours' => '07.00 - 20.00 WIB',
                'price_range' => 'Menengah',
                'image' => 'images/menu/siomay-ayam.jpg',
            ],
            [
                'name' => 'Martabak Manis Legit',
                'slug' => 'martabak-manis-legit',
                'category' => 'Jajanan',
                'description' => 'Martabak manis dengan taburan cokelat dan susu kental manis. Tersedia untuk camilan malam.',
                'address' => 'Jl. Kuliner Utama No. 12, Kota Simulasi',
                'opening_hours' => '16.00 - 24.00 WIB',
                'price_range' => 'Ekonomis',
                'image' => 'images/menu/martabak-cokelat.jpg',
            ],
            [
                'name' => 'Mie Gacoan',
                'slug' => 'mie-gacoan',
                'category' => 'Mie & Dimsum',
                'description' => 'Jaringan restoran dengan menu mi pedas dan dimsum. Entri ini adalah ringkasan umum, bukan profil cabang tertentu.',
                'address' => 'Alamat berbeda menurut cabang; cek aplikasi ShopeeFood untuk lokasi yang tersedia.',
                'opening_hours' => 'Jam operasional berbeda menurut cabang.',
                'price_range' => null,
                'image' => 'images/menu/mie-pedas.jpg',
            ],
        ];

        $menuItems = [
            'warung-nasi-sedap-rasa' => [
                ['name' => 'Nasi Ayam Goreng', 'description' => 'Nasi, ayam goreng, lalapan, dan sambal.', 'price' => 22000, 'image' => 'images/menu/nasi-ayam-goreng.jpg'],
                ['name' => 'Nasi Tempe Penyet', 'description' => 'Nasi putih, tempe penyet, dan sambal.', 'price' => 15000, 'image' => 'images/menu/nasi-tempe-penyet.jpg'],
            ],
            'mie-kuah-hangat-kita' => [
                ['name' => 'Mie Kuah Telur', 'description' => 'Mie kuah dengan telur dan sayuran.', 'price' => 16000, 'image' => 'images/menu/mie-kuah-telur.jpg'],
                ['name' => 'Mie Kuah Komplit', 'description' => 'Mie kuah dengan telur dan topping tambahan.', 'price' => 21000, 'image' => 'images/menu/mie-kuah-komplit.jpg'],
            ],
            'kopi-teduh-senja' => [
                ['name' => 'Kopi Susu Senja', 'description' => 'Kopi susu khas kedai.', 'price' => 18000, 'image' => 'images/menu/kopi-susu-senja.jpg'],
                ['name' => 'Americano', 'description' => 'Kopi hitam tanpa susu.', 'price' => 15000, 'image' => 'images/menu/americano.jpg'],
            ],
            'es-teh-segar-jaya' => [
                ['name' => 'Es Teh Lemon', 'description' => 'Teh dingin dengan lemon.', 'price' => 10000, 'image' => 'images/menu/es-teh-lemon.jpg'],
                ['name' => 'Es Teh Original', 'description' => 'Teh manis dingin.', 'price' => 7000, 'image' => 'images/menu/es-teh-original.jpg'],
            ],
            'sate-bakar-arang' => [
                ['name' => 'Sate Ayam', 'description' => 'Sate ayam dengan bumbu kacang.', 'price' => 25000, 'image' => 'images/menu/sate-ayam.jpg'],
                ['name' => 'Sate Ayam + Nasi', 'description' => 'Sate ayam, bumbu kacang, dan nasi.', 'price' => 32000, 'image' => 'images/menu/sate-ayam-nasi.jpg'],
            ],
            'roti-hangat-bakery' => [
                ['name' => 'Croissant Butter', 'description' => 'Croissant renyah dengan butter.', 'price' => 18000, 'image' => 'images/menu/croissant-butter.jpg'],
                ['name' => 'Roti Cokelat', 'description' => 'Roti manis dengan isian cokelat.', 'price' => 12000, 'image' => 'images/menu/roti-cokelat.jpg'],
            ],
            'bakso-kuah-bening' => [
                ['name' => 'Bakso Kuah', 'description' => 'Bakso sapi dengan kuah bening.', 'price' => 18000, 'image' => 'images/menu/bakso-kuah.jpg'],
                ['name' => 'Bakso Spesial', 'description' => 'Bakso dengan mi dan sayuran.', 'price' => 25000, 'image' => 'images/menu/bakso-spesial.jpg'],
            ],
            'ayam-geprek-pedas-mantap' => [
                ['name' => 'Ayam Geprek', 'description' => 'Ayam geprek dengan sambal dan lalapan.', 'price' => 18000, 'image' => 'images/menu/ayam-geprek.jpg'],
                ['name' => 'Paket Ayam Geprek', 'description' => 'Ayam geprek, nasi, dan lalapan.', 'price' => 24000, 'image' => 'images/menu/paket-ayam-geprek.jpg'],
            ],
            'burger-sudut-kota' => [
                ['name' => 'Classic Burger', 'description' => 'Burger dengan daging panggang dan sayuran.', 'price' => 28000, 'image' => 'images/menu/classic-burger.jpg'],
                ['name' => 'Cheese Burger', 'description' => 'Burger dengan keju dan sayuran.', 'price' => 33000, 'image' => 'images/menu/cheese-burger.jpg'],
            ],
            'pizza-potong-hangat' => [
                ['name' => 'Pizza Keju (1 potong)', 'description' => 'Pizza keju dengan basil.', 'price' => 18000, 'image' => 'images/menu/pizza-keju.jpg'],
                ['name' => 'Pizza Sosis (1 potong)', 'description' => 'Pizza dengan topping sosis dan keju.', 'price' => 22000, 'image' => 'images/menu/pizza-sosis.jpg'],
            ],
            'dimsum-kukus-pagi' => [
                ['name' => 'Siomay Ayam (4 pcs)', 'description' => 'Siomay ayam kukus.', 'price' => 18000, 'image' => 'images/menu/siomay-ayam.jpg'],
                ['name' => 'Dimsum Mix (4 pcs)', 'description' => 'Aneka dimsum kukus.', 'price' => 22000, 'image' => 'images/menu/dimsum-mix.jpg'],
            ],
            'martabak-manis-legit' => [
                ['name' => 'Martabak Cokelat', 'description' => 'Martabak manis dengan taburan cokelat.', 'price' => 28000, 'image' => 'images/menu/martabak-cokelat.jpg'],
                ['name' => 'Martabak Keju Cokelat', 'description' => 'Martabak manis dengan keju dan cokelat.', 'price' => 35000, 'image' => 'images/menu/martabak-keju-cokelat.jpg'],
            ],
            'mie-gacoan' => [
                ['name' => 'Mie Pedas', 'description' => 'Menu mi pedas; bukan representasi menu atau harga resmi.', 'price' => 15000, 'image' => 'images/menu/mie-pedas.jpg'],
                ['name' => 'Dimsum', 'description' => 'Menu dimsum; bukan representasi menu atau harga resmi.', 'price' => 18000, 'image' => 'images/menu/dimsum.jpg'],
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
