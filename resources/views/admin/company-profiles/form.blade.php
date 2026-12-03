@extends('admin.layouts.app')

@section('title', $profile->exists ? 'Ubah Profil' : 'Tambah Profil')

@section('content')
    <div class="mb-4">
        <a class="small text-decoration-none" href="{{ route('admin.company-profiles.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke profil perusahaan</a>
        <h1 class="h2 mt-2 mb-1">{{ $profile->exists ? 'Ubah profil perusahaan' : 'Tambah profil perusahaan' }}</h1>
    </div>
    <form class="card border-0 shadow-sm" action="{{ $profile->exists ? route('admin.company-profiles.update', $profile) : route('admin.company-profiles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($profile->exists) @method('PUT') @endif
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Nama perusahaan</label><input class="form-control" id="name" name="name" value="{{ old('name', $profile->name) }}" maxlength="180" required></div>
                <div class="col-md-6"><label class="form-label" for="tagline">Tagline</label><input class="form-control" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" maxlength="255" required></div>
                <div class="col-12"><label class="form-label" for="about">Tentang perusahaan</label><textarea class="form-control" id="about" name="about" rows="5" required>{{ old('about', $profile->about) }}</textarea></div>
                <div class="col-md-4"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" maxlength="255"></div>
                <div class="col-md-4"><label class="form-label" for="phone">Telepon</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" maxlength="40"></div>
                <div class="col-md-4"><label class="form-label" for="address">Alamat</label><input class="form-control" id="address" name="address" value="{{ old('address', $profile->address) }}" maxlength="255"></div>
                <div class="col-12"><label class="form-label" for="logo">Logo (JPG, PNG, atau WebP; maks. 5 MB)</label><input class="form-control" id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
                @if ($profile->logo)<div class="col-12"><img src="{{ $profile->logo_url }}" alt="Logo {{ $profile->name }}" width="120" class="rounded"></div>@endif
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2"><a class="btn btn-outline-secondary" href="{{ route('admin.company-profiles.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan</button></div>
    </form>
@endsection
