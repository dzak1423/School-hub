@extends('layouts.admin')
@section('title', 'Manage Artikel')
@section('heading', 'Manage Artikel')
@section('actions')
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
@endsection

@section('content')
<div class="table-wrap">
    <table>
        <thead><tr><th>Gambar</th><th>Judul</th><th>Penulis</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($posts as $item)
                <tr>
                    <td>@if ($item->image_url)<img class="thumb" src="{{ $item->image_url }}" alt="">@else<span class="muted">-</span>@endif</td>
                    <td>{{ $item->title }}</td><td>{{ $item->author }}</td><td>{{ $item->published_at->format('d M Y') }}</td><td><span class="tag {{ $item->status ? '' : 'tag-off' }}">{{ $item->status ? 'Publik' : 'Draft' }}</span></td>
                    <td>
                        <div class="row-actions">
                            <a href="{{ route('admin.posts.edit', $item->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                            <form class="inline" method="POST" action="{{ route('admin.posts.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted" style="text-align:center;padding:2rem">Belum ada data. Klik "Tambah" untuk membuat data pertama.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $posts->links('vendor.pagination.schoolhub') }}
@endsection
