@extends('layouts.app')

@section('title', 'Berita')

@section('content')
    @include('partials.page-header', [
        'title' => 'Berita dan Artikel',
        'subtitle' => 'Informasi dan artikel terbaru seputar layanan serta merchant.',
    ])
    <section class="section">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @forelse ($articles as $article)
                    <div class="col">
                        <article class="card h-100 border-0 shadow-sm overflow-hidden">
                            <a href="{{ route('news.show', $article->slug) }}" class="d-block">
                                <img src="{{ $article->image_url }}" class="w-100 object-fit-cover" style="height: 210px" alt="{{ $article->title }}">
                            </a>
                            <div class="card-body">
                                <time class="small text-secondary" datetime="{{ $article->published_at->format('Y-m-d') }}">{{ $article->published_at->format('d M Y') }}</time>
                                <h2 class="h5 mt-2"><a class="text-decoration-none text-dark" href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a></h2>
                                <p class="text-secondary mb-0">{{ $article->excerpt }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><div class="empty-state"><i class="bi bi-newspaper" aria-hidden="true"></i><h2 class="h5 mt-3">Belum ada artikel</h2><p class="text-secondary mb-0">Artikel yang sudah diterbitkan akan ditampilkan di sini.</p></div></div>
                @endforelse
            </div>
            @if ($articles->hasPages())<div class="mt-4">{{ $articles->links() }}</div>@endif
        </div>
    </section>
@endsection
