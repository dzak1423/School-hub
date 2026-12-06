@extends('layouts.admin')
@section('title', 'Manage Fasilitas')
@section('heading', 'Manage Fasilitas')
@section('actions')
    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
@endsection

@section('content')
<div class="table-wrap">
    <table>
        <thead><tr><th>Gambar</th><th>Nama</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($facilities as $item)
                <tr>
                    <td>@if ($item->image_url)<img class="thumb" src="{{ $item->image_url }}" alt="">@else<span class="muted">-</span>@endif</td>
                    <td>{{ $item->name }}</td>
                    <td>
                        <div class="row-actions">
                            <a href="{{ route('admin.facilities.edit', $item->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                            <form class="inline" method="POST" action="{{ route('admin.facilities.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted" style="text-align:center;padding:2rem">Belum ada data. Klik "Tambah" untuk membuat data pertama.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $facilities->links('vendor.pagination.schoolhub') }}
@endsection
