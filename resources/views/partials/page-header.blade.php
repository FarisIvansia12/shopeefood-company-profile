<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
        <h1 class="display-6 fw-bold mb-2">{{ $title }}</h1>
        <p class="lead text-secondary mb-0 col-lg-8">{{ $subtitle }}</p>
    </div>
</section>
