@extends('layouts.app')

@section('title', 'Tentang ShopeeFood')

@section('content')
    @include('partials.page-header', [
        'title' => 'Tentang ShopeeFood',
        'subtitle' => 'Gambaran umum layanan pesan-antar makanan ShopeeFood dan peran setiap pihak di dalamnya.',
    ])

    @if ($companyProfile)
        <section class="section section-alt">
            <div class="container">
                <div class="row align-items-center g-4">
                    @if ($companyProfile->logo)
                        <div class="col-md-3 text-center"><img src="{{ $companyProfile->logo_url }}" alt="Logo {{ $companyProfile->name }}" class="img-fluid rounded" style="max-height: 180px"></div>
                    @endif
                    <div class="{{ $companyProfile->logo ? 'col-md-9' : 'col-12' }}">
                        <span class="eyebrow">Profil perusahaan</span>
                        <h2 class="section-title">{{ $companyProfile->name }}</h2>
                        <p class="lead">{{ $companyProfile->tagline }}</p>
                        <p>{{ $companyProfile->about }}</p>
                        <ul class="list-unstyled mb-0">
                            @if ($companyProfile->email)<li><i class="bi bi-envelope me-2"></i>{{ $companyProfile->email }}</li>@endif
                            @if ($companyProfile->phone)<li><i class="bi bi-telephone me-2"></i>{{ $companyProfile->phone }}</li>@endif
                            @if ($companyProfile->address)<li><i class="bi bi-geo-alt me-2"></i>{{ $companyProfile->address }}</li>@endif
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-7">
                    <span class="eyebrow">Mengenal layanan</span>
                    <h2 class="section-title">Apa itu ShopeeFood</h2>
                    <p>ShopeeFood adalah fitur pesan-antar makanan di dalam aplikasi Shopee. Pelanggan dapat memesan makanan dan minuman dari berbagai merchant, lalu pesanan diantarkan langsung ke alamat yang dipilih.</p>
                    <p>Layanan ini menghubungkan tiga pihak: pelanggan yang memesan, merchant yang menyiapkan pesanan, dan mitra pengemudi yang mengantarkannya.</p>
                    <p class="mb-0">Penjelasan pada halaman ini bersifat umum dan mengacu pada informasi di situs resmi ShopeeFood. Ketentuan, tarif, dan program tertentu tidak dicantumkan karena dapat berubah sewaktu-waktu.</p>
                </div>
                <div class="col-lg-5">
                    <div class="feature-card">
                        <h3 class="mt-0 mb-3">Sekilas layanan</h3>
                        <ul class="fact-list">
                            <li><span>Jenis layanan</span><span>Pesan-antar makanan</span></li>
                            <li><span>Platform</span><span>Aplikasi Shopee</span></li>
                            <li><span>Pihak terlibat</span><span>Pelanggan, merchant, mitra pengemudi</span></li>
                            <li><span>Pengiriman</span><span>Langsung ke alamat pengguna</span></li>
                            <li><span>Situs resmi</span><span><a href="https://www.shopeefood.co.id/" target="_blank" rel="noopener noreferrer">shopeefood.co.id</a></span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="mb-5">
                <span class="eyebrow">Cara kerja</span>
                <h2 class="section-title">Perjalanan satu pesanan</h2>
                <p class="section-lead mb-0">Gambaran umum tahapan sebuah pesanan, dari dipesan hingga diterima.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <h3>Pelanggan memesan</h3>
                        <p>Memilih merchant dan menu di aplikasi, memastikan alamat, memilih pembayaran, lalu memesan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <h3>Merchant menyiapkan</h3>
                        <p>Merchant menerima pesanan dan menyiapkan makanan atau minuman yang dipesan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <h3>Pengemudi mengantar</h3>
                        <p>Mitra pengemudi membawa pesanan dari merchant menuju alamat pelanggan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <span class="step-number">4</span>
                        <h3>Pesanan diterima</h3>
                        <p>Pelanggan menerima pesanan di alamat tujuan dan pesanan selesai.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="mb-5">
                <span class="eyebrow">Hubungan antar pihak</span>
                <h2 class="section-title">Bagaimana pelanggan, merchant, dan pengemudi saling terhubung</h2>
            </div>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-person-fill"></i></span>
                        <h3>Pelanggan dan merchant</h3>
                        <p>Pelanggan memilih menu dari merchant dan memesan lewat aplikasi. Merchant menyediakan menu dan menyiapkan pesanan tersebut.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-shop"></i></span>
                        <h3>Merchant dan mitra pengemudi</h3>
                        <p>Pesanan yang sudah siap diambil mitra pengemudi di lokasi merchant untuk dibawa ke pelanggan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="icon-box"><i class="bi bi-bicycle"></i></span>
                        <h3>Mitra pengemudi dan pelanggan</h3>
                        <p>Mitra pengemudi mengantarkan pesanan ke alamat yang ditentukan pelanggan saat memesan.</p>
                    </div>
                </div>
            </div>
            <div class="flow" aria-label="Alur hubungan antar pihak">
                <span class="flow-item"><i class="bi bi-person-fill"></i> Pelanggan</span>
                <i class="bi bi-arrow-right"></i>
                <span class="flow-item"><i class="bi bi-shop"></i> Merchant</span>
                <i class="bi bi-arrow-right"></i>
                <span class="flow-item"><i class="bi bi-bicycle"></i> Mitra pengemudi</span>
                <i class="bi bi-arrow-right"></i>
                <span class="flow-item"><i class="bi bi-house-door-fill"></i> Pelanggan</span>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="notice">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <div>
                    <strong class="d-block text-dark mb-1">Sumber informasi</strong>
                    Informasi layanan merujuk pada situs resmi
                    <a href="https://www.shopeefood.co.id/" target="_blank" rel="noopener noreferrer">shopeefood.co.id</a>.
                    Website ini adalah proyek akademik independen dan tidak dibuat, dimiliki, atau disahkan oleh ShopeeFood.
                </div>
            </div>
        </div>
    </section>
@endsection
