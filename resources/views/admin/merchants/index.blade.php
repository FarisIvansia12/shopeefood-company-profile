@extends('admin.layouts.app')

@section('title', 'Merchant dan Layanan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 mb-1">Merchant / Layanan</h1><p class="text-secondary mb-0">Kelola data yang ditampilkan pada daftar merchant.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.merchants.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah merchant</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Nama</th><th>Kategori</th><th>Menu</th><th>Gambar</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($merchants as $merchant)
                        <tr>
                            <td class="fw-semibold">{{ $merchant->name }}</td><td>{{ $merchant->category }}</td><td>{{ $merchant->menu_items_count }}</td>
                            <td><img src="{{ $merchant->image_url }}" alt="" width="56" height="42" class="rounded object-fit-cover"></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.merchants.edit', $merchant) }}">Ubah</a>
                                <form class="d-inline" action="{{ route('admin.merchants.destroy', $merchant) }}" method="POST" onsubmit="return confirm('Hapus merchant ini? Menu terkait juga akan dihapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada data merchant.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($merchants->hasPages())<div class="card-footer bg-white">{{ $merchants->links() }}</div>@endif
    </div>
@endsection
