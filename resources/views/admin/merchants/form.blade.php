@extends('admin.layouts.app')

@section('title', $merchant->exists ? 'Ubah Merchant' : 'Tambah Merchant')

@section('content')
    <div class="mb-4">
        <a class="small text-decoration-none" href="{{ route('admin.merchants.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke merchant</a>
        <h1 class="h2 mt-2 mb-1">{{ $merchant->exists ? 'Ubah merchant' : 'Tambah merchant' }}</h1>
        <p class="text-secondary mb-0">Isi informasi layanan dan unggah gambar JPG, PNG, atau WebP (maks. 5 MB).</p>
    </div>
    <form class="card border-0 shadow-sm" action="{{ $merchant->exists ? route('admin.merchants.update', $merchant) : route('admin.merchants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($merchant->exists) @method('PUT') @endif
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Nama merchant</label><input class="form-control" id="name" name="name" value="{{ old('name', $merchant->name) }}" maxlength="120" required></div>
                <div class="col-md-6"><label class="form-label" for="category">Kategori</label><input class="form-control" id="category" name="category" value="{{ old('category', $merchant->category) }}" maxlength="60" required></div>
                <div class="col-12"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="4" maxlength="3000" required>{{ old('description', $merchant->description) }}</textarea></div>
                <div class="col-12"><label class="form-label" for="address">Alamat</label><input class="form-control" id="address" name="address" value="{{ old('address', $merchant->address) }}" maxlength="255" required></div>
                <div class="col-md-6"><label class="form-label" for="opening_hours">Jam operasional</label><input class="form-control" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $merchant->opening_hours) }}" maxlength="60" required></div>
                <div class="col-md-6"><label class="form-label" for="price_range">Kisaran harga</label><input class="form-control" id="price_range" name="price_range" value="{{ old('price_range', $merchant->price_range) }}" maxlength="30"></div>
                <div class="col-12"><label class="form-label" for="image">Gambar {{ $merchant->exists ? '(opsional jika tidak diganti)' : '' }}</label><input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" {{ $merchant->exists ? '' : 'required' }}></div>
                @if ($merchant->exists)<div class="col-12"><img src="{{ $merchant->image_url }}" alt="Gambar {{ $merchant->name }}" width="160" class="rounded"></div>@endif
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2"><a class="btn btn-outline-secondary" href="{{ route('admin.merchants.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan</button></div>
    </form>
@endsection
