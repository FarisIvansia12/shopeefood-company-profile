@extends('layouts.app')

@section('title', $merchant->name)
@section('description', $merchant->description)

@section('content')
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('merchants.index') }}">Daftar Merchant</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $merchant->name }}</li>
                </ol>
            </nav>
            <span class="tag tag-primary mb-2">{{ $merchant->category }}</span>
            <h1 class="display-6 fw-bold mb-2">{{ $merchant->name }}</h1>
            <p class="lead text-secondary mb-0 col-lg-8">Informasi merchant dan daftar menu.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-5">
                    <img
                        class="merchant-detail-image"
                        src="{{ $merchant->image_url }}"
                        alt="{{ $merchant->name }}"
                        width="800"
                        height="600"
                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                    >
                    <div class="feature-card mt-4">
                        <h2 class="h5 mb-3">Informasi merchant</h2>
                        <ul class="list-unstyled merchant-meta merchant-meta-detail mb-0">
                            <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>{{ $merchant->address }}</span></li>
                            <li><i class="bi bi-clock-fill" aria-hidden="true"></i><span>{{ $merchant->opening_hours }}</span></li>
                            <li>
                                <i class="bi bi-tag-fill" aria-hidden="true"></i>
                                <span>Kisaran harga: {{ $merchant->price_range ?? 'Periksa harga terkini di aplikasi ShopeeFood.' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="mb-5">
                        <span class="eyebrow">Tentang merchant</span>
                        <h2 class="section-title">Deskripsi</h2>
                        <p class="text-secondary mb-0">{{ $merchant->description }}</p>
                    </div>

                    <div>
                        <span class="eyebrow">Menu dan harga</span>
                        <h2 class="section-title">Daftar menu</h2>
                        <div class="notice mb-3">
                            <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                            <div>Harga di halaman ini merupakan data simulasi, bukan harga resmi. Harga dan ketersediaan dapat berbeda menurut merchant dan cabang.</div>
                        </div>
                        <div class="menu-list">
                            @forelse ($merchant->menuItems as $menuItem)
                                <article class="menu-item">
                                    <img
                                        class="menu-item-image"
                                        src="{{ $menuItem->image_url }}"
                                        alt="{{ $menuItem->name }}"
                                        width="900"
                                        height="600"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                                    >
                                    <div>
                                        <h3>{{ $menuItem->name }}</h3>
                                        <p>{{ $menuItem->description }}</p>
                                    </div>
                                    <strong>Rp{{ number_format($menuItem->price, 0, ',', '.') }}</strong>
                                </article>
                            @empty
                                <div class="empty-state">
                                    <p class="text-secondary mb-0">Belum ada data menu untuk merchant ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('merchants.index') }}" class="btn btn-outline-primary mt-4">
                        <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali ke daftar merchant
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
