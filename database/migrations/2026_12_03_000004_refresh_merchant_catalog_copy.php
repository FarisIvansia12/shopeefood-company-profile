<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $merchantCopy = [
        'warung-nasi-sedap-rasa' => [
            'old' => [
                'description' => 'Warung demonstrasi yang menyajikan nasi putih dengan ayam goreng, lalapan, dan sambal. Dipakai sebagai contoh merchant makanan berat untuk makan siang.',
                'address' => 'Jl. Contoh Raya No. 1, Kota Contoh',
            ],
            'new' => [
                'description' => 'Warung dengan sajian nasi putih, ayam goreng, lalapan, dan sambal. Pilihan menu makan berat untuk makan siang.',
                'address' => 'Jl. Kuliner Utama No. 1, Kota Simulasi',
            ],
        ],
        'mie-kuah-hangat-kita' => [
            'old' => [
                'description' => 'Mie kuah dengan topping telur, sayuran, dan irisan daun bawang. Dipakai sebagai contoh merchant mie dan bakmi pada data demonstrasi.',
                'address' => 'Jl. Contoh Raya No. 2, Kota Contoh',
            ],
            'new' => [
                'description' => 'Mie kuah dengan topping telur, sayuran, dan irisan daun bawang. Pilihan mi dan bakmi hangat untuk dinikmati kapan saja.',
                'address' => 'Jl. Kuliner Utama No. 2, Kota Simulasi',
            ],
        ],
        'kopi-teduh-senja' => [
            'old' => [
                'description' => 'Kedai kopi contoh dengan menu kopi susu dan minuman hangat. Menggambarkan merchant minuman yang ramai pada sore hingga malam hari.',
                'address' => 'Jl. Contoh Raya No. 3, Kota Contoh',
            ],
            'new' => [
                'description' => 'Kedai kopi dengan menu kopi susu dan minuman hangat. Suasana ramai pada sore hingga malam hari.',
                'address' => 'Jl. Kuliner Utama No. 3, Kota Simulasi',
            ],
        ],
        'es-teh-segar-jaya' => [
            'old' => [
                'description' => 'Gerai minuman contoh dengan es teh segar dan irisan lemon. Menggambarkan merchant minuman dingin berukuran kecil.',
                'address' => 'Jl. Contoh Raya No. 4, Kota Contoh',
            ],
            'new' => [
                'description' => 'Gerai minuman dengan es teh segar dan irisan lemon. Pilihan minuman dingin untuk menemani aktivitas.',
                'address' => 'Jl. Kuliner Utama No. 4, Kota Simulasi',
            ],
        ],
        'sate-bakar-arang' => [
            'old' => [
                'description' => 'Sate ayam bakar dengan bumbu kacang dan irisan bawang. Menggambarkan merchant makan malam yang buka mulai sore hari.',
                'address' => 'Jl. Contoh Raya No. 5, Kota Contoh',
            ],
            'new' => [
                'description' => 'Sate ayam bakar dengan bumbu kacang dan irisan bawang. Disajikan hangat sebagai pilihan makan malam.',
                'address' => 'Jl. Kuliner Utama No. 5, Kota Simulasi',
            ],
        ],
        'roti-hangat-bakery' => [
            'old' => [
                'description' => 'Toko roti contoh dengan croissant dan roti manis yang dipanggang setiap hari. Menggambarkan merchant roti dan kue.',
                'address' => 'Jl. Contoh Raya No. 6, Kota Contoh',
            ],
            'new' => [
                'description' => 'Toko roti dengan croissant dan roti manis yang dipanggang setiap hari. Menyajikan pilihan roti dan kue.',
                'address' => 'Jl. Kuliner Utama No. 6, Kota Simulasi',
            ],
        ],
        'bakso-kuah-bening' => [
            'old' => [
                'description' => 'Bakso sapi dengan kuah bening, sayuran, dan bawang goreng. Menggambarkan merchant makanan berkuah.',
                'address' => 'Jl. Contoh Raya No. 7, Kota Contoh',
            ],
            'new' => [
                'description' => 'Bakso sapi dengan kuah bening, sayuran, dan bawang goreng. Cocok dinikmati hangat.',
                'address' => 'Jl. Kuliner Utama No. 7, Kota Simulasi',
            ],
        ],
        'ayam-geprek-pedas-mantap' => [
            'old' => [
                'description' => 'Ayam goreng yang digeprek dengan sambal cabai segar, disajikan bersama nasi dan lalapan. Contoh merchant ayam untuk pelanggan yang menyukai rasa pedas.',
                'address' => 'Jl. Contoh Raya No. 8, Kota Contoh',
            ],
            'new' => [
                'description' => 'Ayam goreng yang digeprek dengan sambal cabai segar, disajikan bersama nasi dan lalapan. Pilihan ayam pedas untuk penggemar rasa pedas.',
                'address' => 'Jl. Kuliner Utama No. 8, Kota Simulasi',
            ],
        ],
        'burger-sudut-kota' => [
            'old' => [
                'description' => 'Burger dengan roti wijen, daging panggang, keju, dan sayuran segar. Menggambarkan merchant makanan cepat saji.',
                'address' => 'Jl. Contoh Raya No. 9, Kota Contoh',
            ],
            'new' => [
                'description' => 'Burger dengan roti wijen, daging panggang, keju, dan sayuran segar.',
                'address' => 'Jl. Kuliner Utama No. 9, Kota Simulasi',
            ],
        ],
        'pizza-potong-hangat' => [
            'old' => [
                'description' => 'Pizza yang dijual per potong dengan topping keju, sosis sapi, dan daun basil. Contoh merchant makanan gaya barat dengan porsi praktis.',
                'address' => 'Jl. Contoh Raya No. 10, Kota Contoh',
            ],
            'new' => [
                'description' => 'Pizza yang dijual per potong dengan topping keju, sosis sapi, dan daun basil. Pilihan makanan gaya Barat dengan porsi praktis.',
                'address' => 'Jl. Kuliner Utama No. 10, Kota Simulasi',
            ],
        ],
        'dimsum-kukus-pagi' => [
            'old' => [
                'description' => 'Aneka dimsum kukus yang disajikan dalam keranjang bambu. Menggambarkan merchant camilan dan sarapan.',
                'address' => 'Jl. Contoh Raya No. 11, Kota Contoh',
            ],
            'new' => [
                'description' => 'Aneka dimsum kukus yang disajikan dalam keranjang bambu. Pilihan camilan dan sarapan.',
                'address' => 'Jl. Kuliner Utama No. 11, Kota Simulasi',
            ],
        ],
        'martabak-manis-legit' => [
            'old' => [
                'description' => 'Martabak manis dengan taburan cokelat dan susu kental manis. Menggambarkan merchant jajanan malam hari.',
                'address' => 'Jl. Contoh Raya No. 12, Kota Contoh',
            ],
            'new' => [
                'description' => 'Martabak manis dengan taburan cokelat dan susu kental manis. Tersedia untuk camilan malam.',
                'address' => 'Jl. Kuliner Utama No. 12, Kota Simulasi',
            ],
        ],
    ];

    private array $menuItemCopy = [
        [
            'old_name' => 'Mie Pedas (menu contoh)',
            'new_name' => 'Mie Pedas',
            'old_description' => 'Contoh menu mi pedas; bukan representasi menu atau harga resmi.',
            'new_description' => 'Menu mi pedas; bukan representasi menu atau harga resmi.',
        ],
        [
            'old_name' => 'Dimsum (menu contoh)',
            'new_name' => 'Dimsum',
            'old_description' => 'Contoh menu dimsum; bukan representasi menu atau harga resmi.',
            'new_description' => 'Menu dimsum; bukan representasi menu atau harga resmi.',
        ],
    ];

    public function up(): void
    {
        foreach ($this->merchantCopy as $slug => $copy) {
            DB::table('merchants')
                ->where('slug', $slug)
                ->update($copy['new']);
        }

        $merchantId = DB::table('merchants')
            ->where('slug', 'mie-gacoan')
            ->value('id');

        if ($merchantId) {
            foreach ($this->menuItemCopy as $menuItem) {
                DB::table('merchant_menu_items')
                    ->where('merchant_id', $merchantId)
                    ->where('name', $menuItem['old_name'])
                    ->update([
                        'name' => $menuItem['new_name'],
                        'description' => $menuItem['new_description'],
                    ]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->merchantCopy as $slug => $copy) {
            DB::table('merchants')
                ->where('slug', $slug)
                ->update($copy['old']);
        }

        $merchantId = DB::table('merchants')
            ->where('slug', 'mie-gacoan')
            ->value('id');

        if ($merchantId) {
            foreach ($this->menuItemCopy as $menuItem) {
                DB::table('merchant_menu_items')
                    ->where('merchant_id', $merchantId)
                    ->where('name', $menuItem['new_name'])
                    ->update([
                        'name' => $menuItem['old_name'],
                        'description' => $menuItem['old_description'],
                    ]);
            }
        }
    }
};
