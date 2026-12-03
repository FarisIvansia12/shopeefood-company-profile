<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $menuImages = [
        ['warung-nasi-sedap-rasa', 'Nasi Ayam Goreng', 'nasi-ayam-goreng'],
        ['warung-nasi-sedap-rasa', 'Nasi Tempe Penyet', 'nasi-tempe-penyet'],
        ['mie-kuah-hangat-kita', 'Mie Kuah Telur', 'mie-kuah-telur'],
        ['mie-kuah-hangat-kita', 'Mie Kuah Komplit', 'mie-kuah-komplit'],
        ['kopi-teduh-senja', 'Kopi Susu Senja', 'kopi-susu-senja'],
        ['kopi-teduh-senja', 'Americano', 'americano'],
        ['es-teh-segar-jaya', 'Es Teh Lemon', 'es-teh-lemon'],
        ['es-teh-segar-jaya', 'Es Teh Original', 'es-teh-original'],
        ['sate-bakar-arang', 'Sate Ayam', 'sate-ayam'],
        ['sate-bakar-arang', 'Sate Ayam + Nasi', 'sate-ayam-nasi'],
        ['roti-hangat-bakery', 'Croissant Butter', 'croissant-butter'],
        ['roti-hangat-bakery', 'Roti Cokelat', 'roti-cokelat'],
        ['bakso-kuah-bening', 'Bakso Kuah', 'bakso-kuah'],
        ['bakso-kuah-bening', 'Bakso Spesial', 'bakso-spesial'],
        ['ayam-geprek-pedas-mantap', 'Ayam Geprek', 'ayam-geprek'],
        ['ayam-geprek-pedas-mantap', 'Paket Ayam Geprek', 'paket-ayam-geprek'],
        ['burger-sudut-kota', 'Classic Burger', 'classic-burger'],
        ['burger-sudut-kota', 'Cheese Burger', 'cheese-burger'],
        ['pizza-potong-hangat', 'Pizza Keju (1 potong)', 'pizza-keju'],
        ['pizza-potong-hangat', 'Pizza Sosis (1 potong)', 'pizza-sosis'],
        ['dimsum-kukus-pagi', 'Siomay Ayam (4 pcs)', 'siomay-ayam'],
        ['dimsum-kukus-pagi', 'Dimsum Mix (4 pcs)', 'dimsum-mix'],
        ['martabak-manis-legit', 'Martabak Cokelat', 'martabak-cokelat'],
        ['martabak-manis-legit', 'Martabak Keju Cokelat', 'martabak-keju-cokelat'],
        ['mie-gacoan', 'Mie Pedas (menu contoh)', 'mie-pedas'],
        ['mie-gacoan', 'Dimsum (menu contoh)', 'dimsum'],
    ];

    private array $merchantImages = [
        'warung-nasi-sedap-rasa' => 'nasi-ayam-goreng',
        'mie-kuah-hangat-kita' => 'mie-kuah-telur',
        'kopi-teduh-senja' => 'kopi-susu-senja',
        'es-teh-segar-jaya' => 'es-teh-lemon',
        'sate-bakar-arang' => 'sate-ayam',
        'roti-hangat-bakery' => 'croissant-butter',
        'bakso-kuah-bening' => 'bakso-kuah',
        'ayam-geprek-pedas-mantap' => 'ayam-geprek',
        'burger-sudut-kota' => 'classic-burger',
        'pizza-potong-hangat' => 'pizza-keju',
        'dimsum-kukus-pagi' => 'siomay-ayam',
        'martabak-manis-legit' => 'martabak-cokelat',
        'mie-gacoan' => 'mie-pedas',
    ];

    private array $legacyMerchantImages = [
        'warung-nasi-sedap-rasa' => 'images/merchants/nasi-ayam-goreng.svg',
        'mie-kuah-hangat-kita' => 'images/merchants/mie-kuah.svg',
        'kopi-teduh-senja' => 'images/merchants/kopi-susu.svg',
        'es-teh-segar-jaya' => 'images/merchants/es-teh-lemon.svg',
        'sate-bakar-arang' => 'images/merchants/sate-ayam.svg',
        'roti-hangat-bakery' => 'images/merchants/croissant.svg',
        'bakso-kuah-bening' => 'images/merchants/bakso.svg',
        'ayam-geprek-pedas-mantap' => 'images/merchants/ayam-geprek.svg',
        'burger-sudut-kota' => 'images/merchants/burger.svg',
        'pizza-potong-hangat' => 'images/merchants/pizza.svg',
        'dimsum-kukus-pagi' => 'images/merchants/dimsum.svg',
        'martabak-manis-legit' => 'images/merchants/martabak.svg',
        'mie-gacoan' => 'images/merchants/mie-kuah.svg',
    ];

    public function up(): void
    {
        Schema::table('merchant_menu_items', function (Blueprint $table) {
            $table->string('image')->nullable();
        });

        foreach ($this->menuImages as [$merchantSlug, $menuName, $fileName]) {
            $merchantId = DB::table('merchants')
                ->where('slug', $merchantSlug)
                ->value('id');

            if ($merchantId) {
                DB::table('merchant_menu_items')
                    ->where('merchant_id', $merchantId)
                    ->where('name', $menuName)
                    ->update(['image' => 'images/menu/'.$fileName.'.jpg']);
            }
        }

        foreach ($this->merchantImages as $merchantSlug => $fileName) {
            DB::table('merchants')
                ->where('slug', $merchantSlug)
                ->update(['image' => 'images/menu/'.$fileName.'.jpg']);
        }
    }

    public function down(): void
    {
        foreach ($this->legacyMerchantImages as $merchantSlug => $imagePath) {
            DB::table('merchants')
                ->where('slug', $merchantSlug)
                ->update(['image' => $imagePath]);
        }

        Schema::table('merchant_menu_items', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
