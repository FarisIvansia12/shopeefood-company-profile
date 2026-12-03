@extends('admin.layouts.app')

@section('title', 'Profil Perusahaan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 mb-1">Profil Perusahaan</h1><p class="text-secondary mb-0">Kelola identitas, deskripsi, dan kontak perusahaan.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.company-profiles.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah profil</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Nama</th><th>Tagline</th><th>Email</th><th>Logo</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($profiles as $profile)
                        <tr>
                            <td class="fw-semibold">{{ $profile->name }}</td><td>{{ $profile->tagline }}</td><td>{{ $profile->email ?? '—' }}</td>
                            <td>@if ($profile->logo)<img src="{{ $profile->logo_url }}" alt="" width="48" height="48" class="rounded object-fit-cover">@else — @endif</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.company-profiles.edit', $profile) }}">Ubah</a>
                                <form class="d-inline" action="{{ route('admin.company-profiles.destroy', $profile) }}" method="POST" onsubmit="return confirm('Hapus profil ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada profil perusahaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($profiles->hasPages())<div class="card-footer bg-white">{{ $profiles->links() }}</div>@endif
    </div>
@endsection
