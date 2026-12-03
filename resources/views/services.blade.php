@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    @include('partials.page-header', [
        'title' => 'Layanan',
        'subtitle' => 'Fitur yang tersedia di ShopeeFood bagi pelanggan dan merchant, berdasarkan informasi di situs resmi.',
    ])

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-bag-check-fill"></i></span>
                        <h3>Pesan-antar makanan</h3>
                        <p>Pesan makanan dan minuman langsung dari aplikasi Shopee tanpa perlu datang ke lokasi merchant.</p>
                        <span class="tag tag-primary mt-3">Pelanggan</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-shop"></i></span>
                        <h3>Pilihan merchant dan menu</h3>
                        <p>Telusuri menu yang beragam dari merchant di sekitar pengguna, lalu pilih sesuai selera.</p>
                        <span class="tag tag-primary mt-3">Pelanggan</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-percent"></i></span>
                        <h3>Promo dan diskon</h3>
                        <p>Lihat promosi dan diskon yang ditawarkan berbagai merchant sebelum menyelesaikan pesanan.</p>
                        <span class="tag tag-primary mt-3">Pelanggan</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-geo-alt-fill"></i></span>
                        <h3>Alamat pengiriman</h3>
                        <p>Pastikan alamat tujuan sudah benar sebelum memesan agar pesanan sampai di lokasi yang tepat.</p>
                        <span class="tag tag-primary mt-3">Pelanggan</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-credit-card-fill"></i></span>
                        <h3>Pilihan pembayaran</h3>
                        <p>Pilih metode pembayaran yang tersedia di aplikasi pada tahap akhir pemesanan.</p>
                        <span class="tag tag-primary mt-3">Pelanggan</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-truck"></i></span>
                        <h3>Pengantaran langsung</h3>
                        <p>Pesanan diantarkan langsung ke alamat pengguna, sehingga tidak perlu mengambil sendiri.</p>
                        <span class="tag tag-primary mt-3">Pelanggan</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-person-plus-fill"></i></span>
                        <h3>Pendaftaran merchant</h3>
                        <p>Penjual makanan dan minuman dapat bergabung sebagai merchant melalui halaman pendaftaran resmi.</p>
                        <span class="tag mt-3">Merchant</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-question-circle-fill"></i></span>
                        <h3>Pertanyaan umum</h3>
                        <p>Jawaban atas pertanyaan yang sering diajukan tersedia untuk pelanggan maupun merchant.</p>
                        <span class="tag mt-3">Pelanggan dan merchant</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <span class="eyebrow">Alur pemesanan</span>
                    <h2 class="section-title">Enam langkah memesan di ShopeeFood</h2>
                    <p class="section-lead">Urutan berikut mengikuti panduan pemesanan pada situs resmi ShopeeFood.</p>
                    <a href="https://www.shopeefood.co.id/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary mt-2">
                        Buka situs resmi <i class="bi bi-box-arrow-up-right ms-1"></i>
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="step-card">
                        <div class="step-inline">
                            <span class="step-number">1</span>
                            <div><h3>Pilih ShopeeFood</h3><p>Buka aplikasi Shopee, lalu pilih ShopeeFood.</p></div>
                        </div>
                        <div class="step-inline">
                            <span class="step-number">2</span>
                            <div><h3>Pilih merchant dan menu</h3><p>Tentukan merchant dan menu yang diinginkan.</p></div>
                        </div>
                        <div class="step-inline">
                            <span class="step-number">3</span>
                            <div><h3>Tambahkan ke keranjang</h3><p>Masukkan menu pilihan ke keranjang pesanan.</p></div>
                        </div>
                        <div class="step-inline">
                            <span class="step-number">4</span>
                            <div><h3>Pastikan alamat pengiriman</h3><p>Periksa kembali alamat tujuan pengantaran.</p></div>
                        </div>
                        <div class="step-inline">
                            <span class="step-number">5</span>
                            <div><h3>Pilih pembayaran</h3><p>Tentukan metode pembayaran yang akan digunakan.</p></div>
                        </div>
                        <div class="step-inline">
                            <span class="step-number">6</span>
                            <div><h3>Pesan</h3><p>Konfirmasi pesanan dan tunggu pengantaran.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-band">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <h2 class="mb-2">Lihat merchant pada daftar contoh</h2>
                        <p class="mb-0">Daftar merchant memperlihatkan bagaimana data penjual ditampilkan lengkap dengan kategori, alamat, dan jam buka.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('merchants.index') }}" class="btn btn-primary">Buka Daftar Merchant</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
