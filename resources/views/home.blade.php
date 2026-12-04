@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero hero-home">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 hero-copy">
                    <span class="eyebrow hero-eyebrow"><i class="bi bi-stars me-2"></i>Studi kasus layanan pesan-antar</span>
                    <h1 class="hero-title">Kenali ShopeeFood, <span>dari dekat.</span></h1>
                    <p class="hero-text mb-4">Jelajahi cara kerja layanan, kenali peran pelanggan dan mitra, lalu temukan inspirasi dari berbagai merchant.</p>
                    <span class="hero-note"><i class="bi bi-info-circle-fill"></i> Profil independen untuk keperluan akademik, bukan situs resmi ShopeeFood.</span>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <div class="hero-visual-orbit"></div>
                        @if ($featuredMerchants->isNotEmpty())
                            <div class="hero-collage">
                            @foreach ($featuredMerchants->take(3) as $merchant)
                                <img src="{{ $merchant->image_url }}"
                                     alt="{{ $merchant->name }}"
                                     width="800"
                                     height="600"
                                     @class(['hero-food-main' => $loop->first, 'hero-food-small' => !$loop->first])
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
                            @endforeach
                            </div>
                        @else
                            <div class="hero-visual-empty"><i class="bi bi-egg-fried"></i></div>
                        @endif
                        <div class="hero-float-card hero-float-top">
                            <span class="hero-float-icon"><i class="bi bi-heart-fill"></i></span>
                            <span><strong>Banyak pilihan</strong><small>Untuk setiap selera</small></span>
                        </div>
                        <div class="hero-float-card hero-float-bottom">
                            <span class="hero-float-icon"><i class="bi bi-bicycle"></i></span>
                            <span><strong>Dari merchant ke kamu</strong><small>Kenali alur pesan-antar</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 border-bottom bg-white">
        <div class="container">
            <div class="row g-3">
                <div class="col-sm-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-shop"></i></div>
                        <div><div class="stat-value">{{ $merchantCount }}</div>
                        <div class="stat-label">Merchant di katalog</div></div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-grid"></i></div>
                        <div><div class="stat-value">{{ $categoryCount }}</div>
                        <div class="stat-label">Kategori pilihan</div></div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-people"></i></div>
                        <div><div class="stat-value">3</div>
                        <div class="stat-label">Peran yang saling terhubung</div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="mb-5">
                <span class="eyebrow">Tiga peran utama</span>
                <h2 class="section-title">Siapa saja yang terlibat dalam satu pesanan</h2>
                <p class="section-lead mb-0">Setiap pesanan melibatkan tiga pihak yang saling terhubung melalui aplikasi.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="icon-box icon-box-orange"><i class="bi bi-person-fill"></i></span>
                        <h3>Pelanggan</h3>
                        <p>Memilih merchant dan menu di aplikasi Shopee, memastikan alamat pengiriman, memilih pembayaran, lalu memesan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="icon-box icon-box-green"><i class="bi bi-shop"></i></span>
                        <h3>Merchant</h3>
                        <p>Penjual makanan dan minuman yang menyediakan menu dan menyiapkan pesanan. Calon merchant dapat mendaftar melalui halaman resmi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="icon-box icon-box-blue"><i class="bi bi-bicycle"></i></span>
                        <h3>Mitra pengemudi</h3>
                        <p>Mengantarkan pesanan dari merchant ke alamat pelanggan sehingga pesanan sampai langsung ke tujuan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
