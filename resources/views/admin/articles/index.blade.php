@extends('admin.layouts.app')

@section('title', 'Artikel')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 mb-1">Artikel / Berita</h1><p class="text-secondary mb-0">Kelola artikel dan gambar yang menyertainya.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.articles.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah artikel</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Judul</th><th>Tanggal terbit</th><th>Gambar</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td><div class="fw-semibold">{{ $article->title }}</div><small class="text-secondary">{{ $article->excerpt }}</small></td>
                            <td>{{ $article->published_at?->format('d M Y') ?? 'Draft' }}</td>
                            <td><img src="{{ $article->image_url }}" alt="" width="56" height="42" class="rounded object-fit-cover"></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.articles.edit', $article) }}">Ubah</a>
                                <form class="d-inline" action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada artikel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($articles->hasPages())<div class="card-footer bg-white">{{ $articles->links() }}</div>@endif
    </div>
@endsection
