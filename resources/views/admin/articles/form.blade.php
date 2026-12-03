@extends('admin.layouts.app')

@section('title', $article->exists ? 'Ubah Artikel' : 'Tambah Artikel')

@section('content')
    <div class="mb-4">
        <a class="small text-decoration-none" href="{{ route('admin.articles.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke artikel</a>
        <h1 class="h2 mt-2 mb-1">{{ $article->exists ? 'Ubah artikel' : 'Tambah artikel' }}</h1>
        <p class="text-secondary mb-0">Gambar JPG, PNG, atau WebP maksimal 5 MB.</p>
    </div>
    <form class="card border-0 shadow-sm" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($article->exists) @method('PUT') @endif
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-12"><label class="form-label" for="title">Judul</label><input class="form-control" id="title" name="title" value="{{ old('title', $article->title) }}" maxlength="180" required></div>
                <div class="col-12"><label class="form-label" for="excerpt">Ringkasan</label><textarea class="form-control" id="excerpt" name="excerpt" rows="2" maxlength="300" required>{{ old('excerpt', $article->excerpt) }}</textarea></div>
                <div class="col-12"><label class="form-label" for="content">Isi artikel</label><textarea class="form-control" id="content" name="content" rows="8" minlength="20" required>{{ old('content', $article->content) }}</textarea></div>
                <div class="col-md-6"><label class="form-label" for="published_at">Tanggal terbit</label><input class="form-control" id="published_at" name="published_at" type="date" value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}"></div>
                <div class="col-md-6"><label class="form-label" for="image">Gambar {{ $article->exists ? '(opsional jika tidak diganti)' : '' }}</label><input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" {{ $article->exists ? '' : 'required' }}></div>
                @if ($article->exists)<div class="col-12"><img src="{{ $article->image_url }}" alt="Gambar artikel {{ $article->title }}" width="180" class="rounded"></div>@endif
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2"><a class="btn btn-outline-secondary" href="{{ route('admin.articles.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan</button></div>
    </form>
@endsection
