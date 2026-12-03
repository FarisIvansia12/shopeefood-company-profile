<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="footer-brand mb-3" href="{{ route('home') }}">
                    <span class="brand-mark"><i class="bi bi-basket2-fill"></i></span>
                    ShopeeFood Indonesia
                </a>
                <p class="mb-0 pe-lg-5">Website company profile dengan studi kasus layanan pesan-antar makanan ShopeeFood, disusun sebagai tugas praktikum Rekayasa Web.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2>Menu</h2>
                <ul class="list-unstyled footer-links mb-0">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang ShopeeFood</a></li>
                    <li><a href="{{ route('services') }}">Layanan</a></li>
                    <li><a href="{{ route('merchants.index') }}">Daftar Merchant</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h2>Sumber resmi</h2>
                <ul class="list-unstyled footer-links mb-0">
                    <li>
                        <a href="https://www.shopeefood.co.id/" target="_blank" rel="noopener noreferrer">
                            Situs ShopeeFood Indonesia <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3">
            <p class="mb-0">&copy; {{ date('Y') }} Proyek akademik independen. Website ini bukan situs resmi ShopeeFood dan tidak berafiliasi dengan ShopeeFood.</p>
        </div>
    </div>
</footer>
