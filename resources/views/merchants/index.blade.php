@extends('layouts.app')

@section('title', 'Daftar Merchant')

@section('content')
    @include('partials.page-header', [
        'title' => 'Daftar Merchant',
        'subtitle' => 'Kumpulan merchant makanan dan minuman yang dibaca langsung dari database.',
    ])

    <section class="section">
        <div class="container">
            <div class="notice mb-4">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <div>Sebagian besar entri adalah data simulasi. Mie Gacoan merupakan ringkasan umum merek, bukan cabang atau daftar resmi mitra ShopeeFood; alamat dan jam buka dapat berbeda menurut cabang.</div>
            </div>

            <form action="{{ route('merchants.index') }}" method="GET" class="mb-4">
                <label for="merchant-search" class="form-label fw-semibold">Cari merchant</label>
                <div class="input-group">
                    <input
                        id="merchant-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari nama, kategori, atau deskripsi"
                        maxlength="100"
                    >
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search me-1" aria-hidden="true"></i>Cari
                    </button>
                    @if ($search !== '')
                        <a class="btn btn-outline-secondary d-flex align-items-center" href="{{ route('merchants.index') }}">Hapus</a>
                    @endif
                </div>
            </form>

            @if ($merchants->isNotEmpty())
                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                    <span class="fw-semibold me-1">{{ $merchants->count() }} merchant ditemukan</span>
                    <span class="text-secondary">dalam {{ $categories->count() }} kategori:</span>
                    @foreach ($categories as $category)
                        <span class="tag">{{ $category }}</span>
                    @endforeach
                </div>
            @endif

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                @forelse ($merchants as $merchant)
                    <div class="col">
                        @include('partials.merchant-card', ['merchant' => $merchant])
                    </div>
                @empty
                    <div class="col-12">
                        @include('partials.empty-state', [
                            'title' => $search !== '' ? 'Merchant tidak ditemukan' : 'Data merchant belum tersedia',
                            'message' => $search !== ''
                                ? 'Coba kata kunci lain atau hapus pencarian untuk melihat semua merchant.'
                                : 'Daftar merchant akan tampil di sini setelah data ditambahkan.',
                        ])
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
