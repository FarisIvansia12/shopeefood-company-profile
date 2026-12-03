@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->excerpt)

@section('content')
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Berita</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $article->title }}</li>
                </ol>
            </nav>
            <time class="small text-secondary" datetime="{{ $article->published_at->format('Y-m-d') }}">{{ $article->published_at->format('d M Y') }}</time>
            <h1 class="display-6 fw-bold mt-2 mb-2">{{ $article->title }}</h1>
            <p class="lead text-secondary mb-0 col-lg-8">{{ $article->excerpt }}</p>
        </div>
    </section>
    <article class="section">
        <div class="container" style="max-width: 860px">
            <img class="w-100 rounded-4 object-fit-cover mb-4" style="max-height: 440px" src="{{ $article->image_url }}" alt="{{ $article->title }}">
            <div class="fs-5" style="white-space: pre-line">{{ $article->content }}</div>
            <a href="{{ route('news.index') }}" class="btn btn-outline-primary mt-4"><i class="bi bi-arrow-left me-2"></i>Kembali ke berita</a>
        </div>
    </article>
@endsection
