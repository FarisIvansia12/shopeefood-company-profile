PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);
INSERT INTO migrations VALUES(1,'2026_10_16_000000_create_merchants_table',1);
INSERT INTO migrations VALUES(2,'2026_10_16_010000_create_merchant_menu_items_table',2);
INSERT INTO migrations VALUES(3,'2026_12_03_000000_create_admin_users_table',3);
INSERT INTO migrations VALUES(4,'2026_12_03_000001_create_articles_table',3);
INSERT INTO migrations VALUES(5,'2026_12_03_000002_create_company_profiles_table',3);
CREATE TABLE IF NOT EXISTS "merchants" ("id" integer primary key autoincrement not null, "name" varchar not null, "slug" varchar not null, "category" varchar not null, "description" text not null, "address" varchar not null, "opening_hours" varchar not null, "price_range" varchar, "image" varchar not null, "created_at" datetime, "updated_at" datetime);
INSERT INTO merchants VALUES(1,'Warung Nasi Sedap Rasa','warung-nasi-sedap-rasa','Nasi & Lauk','Warung demonstrasi yang menyajikan nasi putih dengan ayam goreng, lalapan, dan sambal. Dipakai sebagai contoh merchant makanan berat untuk makan siang.','Jl. Contoh Raya No. 1, Kota Contoh','07.00 - 21.00 WIB','Ekonomis','images/merchants/nasi-ayam-goreng.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(2,'Mie Kuah Hangat Kita','mie-kuah-hangat-kita','Mie & Bakmi','Mie kuah dengan topping telur, sayuran, dan irisan daun bawang. Dipakai sebagai contoh merchant mie dan bakmi pada data demonstrasi.','Jl. Contoh Raya No. 2, Kota Contoh','10.00 - 22.00 WIB','Ekonomis','images/merchants/mie-kuah.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(3,'Kopi Teduh Senja','kopi-teduh-senja','Kopi & Minuman','Kedai kopi contoh dengan menu kopi susu dan minuman hangat. Menggambarkan merchant minuman yang ramai pada sore hingga malam hari.','Jl. Contoh Raya No. 3, Kota Contoh','08.00 - 23.00 WIB','Menengah','images/merchants/kopi-susu.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(4,'Es Teh Segar Jaya','es-teh-segar-jaya','Minuman','Gerai minuman contoh dengan es teh segar dan irisan lemon. Menggambarkan merchant minuman dingin berukuran kecil.','Jl. Contoh Raya No. 4, Kota Contoh','09.00 - 21.00 WIB','Ekonomis','images/merchants/es-teh-lemon.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(5,'Sate Bakar Arang','sate-bakar-arang','Sate','Sate ayam bakar dengan bumbu kacang dan irisan bawang. Menggambarkan merchant makan malam yang buka mulai sore hari.','Jl. Contoh Raya No. 5, Kota Contoh','16.00 - 23.00 WIB','Menengah','images/merchants/sate-ayam.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(6,'Roti Hangat Bakery','roti-hangat-bakery','Roti & Kue','Toko roti contoh dengan croissant dan roti manis yang dipanggang setiap hari. Menggambarkan merchant roti dan kue.','Jl. Contoh Raya No. 6, Kota Contoh','06.00 - 20.00 WIB','Menengah','images/merchants/croissant.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(7,'Bakso Kuah Bening','bakso-kuah-bening','Bakso & Soto','Bakso sapi dengan kuah bening, sayuran, dan bawang goreng. Menggambarkan merchant makanan berkuah.','Jl. Contoh Raya No. 7, Kota Contoh','09.00 - 21.00 WIB','Ekonomis','images/merchants/bakso.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(8,'Ayam Geprek Pedas Mantap','ayam-geprek-pedas-mantap','Ayam & Bebek','Ayam goreng yang digeprek dengan sambal cabai segar, disajikan bersama nasi dan lalapan. Contoh merchant ayam untuk pelanggan yang menyukai rasa pedas.','Jl. Contoh Raya No. 8, Kota Contoh','10.00 - 22.00 WIB','Ekonomis','images/merchants/ayam-geprek.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(9,'Burger Sudut Kota','burger-sudut-kota','Cepat Saji','Burger dengan roti wijen, daging panggang, keju, dan sayuran segar. Menggambarkan merchant makanan cepat saji.','Jl. Contoh Raya No. 9, Kota Contoh','10.00 - 23.00 WIB','Menengah','images/merchants/burger.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(10,'Pizza Potong Hangat','pizza-potong-hangat','Western','Pizza yang dijual per potong dengan topping keju, sosis sapi, dan daun basil. Contoh merchant makanan gaya barat dengan porsi praktis.','Jl. Contoh Raya No. 10, Kota Contoh','11.00 - 22.00 WIB','Menengah','images/merchants/pizza.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(11,'Dimsum Kukus Pagi','dimsum-kukus-pagi','Dimsum','Aneka dimsum kukus yang disajikan dalam keranjang bambu. Menggambarkan merchant camilan dan sarapan.','Jl. Contoh Raya No. 11, Kota Contoh','07.00 - 20.00 WIB','Menengah','images/merchants/dimsum.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(12,'Martabak Manis Legit','martabak-manis-legit','Jajanan','Martabak manis dengan taburan cokelat dan susu kental manis. Menggambarkan merchant jajanan malam hari.','Jl. Contoh Raya No. 12, Kota Contoh','16.00 - 24.00 WIB','Ekonomis','images/merchants/martabak.svg','2026-10-16 01:31:53','2026-10-16 01:31:53');
INSERT INTO merchants VALUES(13,'Mie Gacoan','mie-gacoan','Mie & Dimsum','Jaringan restoran dengan menu mi pedas dan dimsum. Entri ini adalah ringkasan umum, bukan profil cabang tertentu.','Alamat berbeda menurut cabang; cek aplikasi ShopeeFood untuk lokasi yang tersedia.','Jam operasional berbeda menurut cabang.',NULL,'images/merchants/mie-kuah.svg','2026-10-16 01:50:59','2026-10-16 01:50:59');
CREATE TABLE IF NOT EXISTS "merchant_menu_items" ("id" integer primary key autoincrement not null, "merchant_id" integer not null, "name" varchar not null, "description" varchar, "price" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("merchant_id") references "merchants"("id") on delete cascade);
INSERT INTO merchant_menu_items VALUES(1,1,'Nasi Ayam Goreng','Nasi, ayam goreng, lalapan, dan sambal.',22000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(2,1,'Nasi Tempe Penyet','Nasi putih, tempe penyet, dan sambal.',15000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(3,2,'Mie Kuah Telur','Mie kuah dengan telur dan sayuran.',16000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(4,2,'Mie Kuah Komplit','Mie kuah dengan telur dan topping tambahan.',21000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(5,3,'Kopi Susu Senja','Kopi susu khas kedai.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(6,3,'Americano','Kopi hitam tanpa susu.',15000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(7,4,'Es Teh Lemon','Teh dingin dengan lemon.',10000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(8,4,'Es Teh Original','Teh manis dingin.',7000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(9,5,'Sate Ayam','Sate ayam dengan bumbu kacang.',25000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(10,5,'Sate Ayam + Nasi','Sate ayam, bumbu kacang, dan nasi.',32000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(11,6,'Croissant Butter','Croissant renyah dengan butter.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(12,6,'Roti Cokelat','Roti manis dengan isian cokelat.',12000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(13,7,'Bakso Kuah','Bakso sapi dengan kuah bening.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(14,7,'Bakso Spesial','Bakso dengan mi dan sayuran.',25000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(15,8,'Ayam Geprek','Ayam geprek dengan sambal dan lalapan.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(16,8,'Paket Ayam Geprek','Ayam geprek, nasi, dan lalapan.',24000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(17,9,'Classic Burger','Burger dengan daging panggang dan sayuran.',28000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(18,9,'Cheese Burger','Burger dengan keju dan sayuran.',33000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(19,10,'Pizza Keju (1 potong)','Pizza keju dengan basil.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(20,10,'Pizza Sosis (1 potong)','Pizza dengan topping sosis dan keju.',22000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(21,11,'Siomay Ayam (4 pcs)','Siomay ayam kukus.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(22,11,'Dimsum Mix (4 pcs)','Aneka dimsum kukus.',22000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(23,12,'Martabak Cokelat','Martabak manis dengan taburan cokelat.',28000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(24,12,'Martabak Keju Cokelat','Martabak manis dengan keju dan cokelat.',35000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(25,13,'Mie Pedas (menu contoh)','Contoh menu mi pedas; bukan representasi menu atau harga resmi.',15000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
INSERT INTO merchant_menu_items VALUES(26,13,'Dimsum (menu contoh)','Contoh menu dimsum; bukan representasi menu atau harga resmi.',18000,'2026-10-16 02:00:12','2026-10-16 02:00:12');
CREATE TABLE IF NOT EXISTS "admin_users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "password" varchar not null, "created_at" datetime, "updated_at" datetime);
CREATE TABLE IF NOT EXISTS "articles" ("id" integer primary key autoincrement not null, "title" varchar not null, "slug" varchar not null, "excerpt" varchar not null, "content" text not null, "image" varchar not null, "published_at" date, "created_at" datetime, "updated_at" datetime);
CREATE TABLE IF NOT EXISTS "company_profiles" ("id" integer primary key autoincrement not null, "name" varchar not null, "tagline" varchar not null, "about" text not null, "email" varchar, "phone" varchar, "address" varchar, "logo" varchar, "created_at" datetime, "updated_at" datetime);
INSERT INTO articles VALUES(1,'Isi Piring Lebih Beragam: Cara Sederhana Menyusun Menu','isi-piring-lebih-beragam','Kenali prinsip keberagaman, keseimbangan, kecukupan, dan moderasi saat menyusun pilihan makanan sehari-hari.','Menu sehari-hari tidak harus rumit untuk terasa lebih beragam. Organisasi Kesehatan Dunia (WHO) menjelaskan bahwa pola makan sehat bertumpu pada kecukupan, keseimbangan, moderasi, dan keberagaman. Penerapannya dapat disesuaikan dengan kebutuhan, kebiasaan, serta bahan pangan yang tersedia di sekitar.

Saat memilih menu, cobalah memadukan sumber karbohidrat dengan lauk berprotein dan sayuran. Buah dapat menjadi pilihan pelengkap. Mengganti jenis bahan dari waktu ke waktu juga membantu menghadirkan variasi rasa dan tekstur di meja makan.

Tidak ada satu susunan menu yang cocok untuk semua orang. Kebutuhan dapat berbeda karena usia, aktivitas, kondisi kesehatan, alergi, maupun kebiasaan setempat. Untuk kebutuhan medis atau pengaturan diet khusus, konsultasikan pilihan makanan dengan tenaga kesehatan.

Artikel ini merupakan ringkasan edukatif, bukan saran medis. Sumber bacaan: WHO, Healthy diet — https://www.who.int/news-room/fact-sheets/detail/healthy-diet','images/menu/nasi-ayam-goreng.jpg','2026-12-04','2026-12-04 15:29:06','2026-12-04 15:29:06');
INSERT INTO articles VALUES(2,'Lima Kebiasaan Dasar Menjaga Keamanan Makanan','lima-kebiasaan-aman-menjaga-makanan','Langkah sederhana seperti menjaga kebersihan dan memisahkan bahan mentah membantu membangun kebiasaan penanganan makanan yang lebih aman.','Keamanan makanan dimulai dari cara bahan dan makanan ditangani. WHO merangkum lima pesan dasar untuk menjaga makanan tetap aman: jaga kebersihan, pisahkan bahan mentah dan makanan matang, masak hingga benar-benar matang, simpan pada suhu yang aman, serta gunakan air dan bahan baku yang aman.

Kebiasaan tersebut bisa diterapkan di rumah maupun saat menyiapkan pesanan. Cuci tangan dan peralatan yang digunakan, hindari meletakkan makanan matang bersama bahan mentah, dan ikuti petunjuk penyimpanan pada kemasan. Untuk makanan pesan antar, periksa kemasan saat diterima dan simpan atau konsumsi sesuai jenis makanannya.

Jika kondisi makanan atau kemasannya tampak tidak wajar, jangan mengambil risiko untuk mengonsumsinya. Informasi ini bersifat umum; ikuti petunjuk keamanan pangan dari sumber resmi setempat bila tersedia.

Sumber bacaan: WHO, Five keys to safer food manual — https://www.who.int/publications/i/item/9789241594639','images/menu/bakso-kuah.jpg','2026-12-04','2026-12-04 15:29:06','2026-12-04 15:29:06');
INSERT INTO company_profiles VALUES(1,'ShopeeFood','Layanan pesan-antar makanan melalui aplikasi Shopee.','ShopeeFood adalah fitur pesan-antar makanan dalam aplikasi Shopee. Pelanggan dapat memilih makanan dari merchant yang tersedia dan meminta pesanan diantarkan. Profil ringkas ini dibuat untuk keperluan akademik, bukan profil resmi perusahaan; ketersediaan merchant dan layanan dapat berbeda menurut lokasi dan waktu. Sumber informasi: https://www.shopeefood.co.id/',NULL,NULL,NULL,NULL,'2026-12-04 15:29:06','2026-12-04 15:29:06');
DELETE FROM sqlite_sequence;
INSERT INTO sqlite_sequence VALUES('migrations',5);
INSERT INTO sqlite_sequence VALUES('merchants',13);
INSERT INTO sqlite_sequence VALUES('merchant_menu_items',26);
INSERT INTO sqlite_sequence VALUES('admin_users',1);
INSERT INTO sqlite_sequence VALUES('articles',2);
INSERT INTO sqlite_sequence VALUES('company_profiles',1);
CREATE UNIQUE INDEX "merchants_slug_unique" on "merchants" ("slug");
CREATE UNIQUE INDEX "merchant_menu_items_merchant_id_name_unique" on "merchant_menu_items" ("merchant_id", "name");
CREATE UNIQUE INDEX "admin_users_email_unique" on "admin_users" ("email");
CREATE UNIQUE INDEX "articles_slug_unique" on "articles" ("slug");
COMMIT;
