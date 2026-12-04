<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg bg-white border-bottom" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-basket2-fill"></i></span>
                <span class="brand-text">ShopeeFood<small>Studi kasus company profile</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto gap-lg-1">
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>Tentang ShopeeFood</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('services')]) href="{{ route('services') }}" @if (request()->routeIs('services')) aria-current="page" @endif>Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('merchants.*')]) href="{{ route('merchants.index') }}" @if (request()->routeIs('merchants.*')) aria-current="page" @endif>Daftar Merchant</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('news.*')]) href="{{ route('news.index') }}" @if (request()->routeIs('news.*')) aria-current="page" @endif>Berita</a>
                    </li>
                </ul>
                <a class="btn btn-outline-primary ms-lg-3 mt-3 mt-lg-0" href="{{ route('admin.login') }}">
                    <i class="bi bi-person-lock me-1" aria-hidden="true"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>
</header>
