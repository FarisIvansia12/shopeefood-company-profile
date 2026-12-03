@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="text-primary text-uppercase fw-bold small">Panel administrator</span>
            <h1 class="h2 mb-1">Dashboard</h1>
            <p class="text-secondary mb-0">Ringkasan data company profile ShopeeFood.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('admin.reports.merchants') }}">
            <i class="bi bi-file-earmark-pdf me-1"></i>Unduh laporan merchant
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-secondary">Merchant / layanan</div>
                <div class="display-6 fw-bold">{{ $merchantCount }}</div>
                <a href="{{ route('admin.merchants.index') }}">Kelola data <i class="bi bi-arrow-right"></i></a>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-secondary">Artikel / berita</div>
                <div class="display-6 fw-bold">{{ $articleCount }}</div>
                <a href="{{ route('admin.articles.index') }}">Kelola data <i class="bi bi-arrow-right"></i></a>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-secondary">Profil perusahaan</div>
                <div class="display-6 fw-bold">{{ $profileCount }}</div>
                <a href="{{ route('admin.company-profiles.index') }}">Kelola data <i class="bi bi-arrow-right"></i></a>
            </div></div>
        </div>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="h5">Akses cepat</h2>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{ route('admin.articles.create') }}">Tambah artikel</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.merchants.create') }}">Tambah merchant</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.company-profiles.create') }}">Tambah profil perusahaan</a>
            </div>
        </div>
    </section>
@endsection
