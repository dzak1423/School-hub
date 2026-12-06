@extends('layouts.admin')
@section('title', 'Manage Guru')
@section('heading', 'Manage Guru')
@section('actions')
    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
@endsection

@section('content')
<div class="table-wrap">
    <table>
        <thead><tr><th>Gambar</th><th>Nama</th><th>Jabatan</th><th>Mata pelajaran</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($teachers as $item)
                <tr>
                    <td>@if ($item->image_url)<img class="thumb round" src="{{ $item->image_url }}" alt="">@else<span class="muted">-</span>@endif</td>
                    <td>{{ $item->name }}</td><td>{{ $item->position }}</td><td>{{ $item->subject }}</td>
                    <td>
                        <div class="row-actions">
                            <a href="{{ route('admin.teachers.edit', $item->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                            <form class="inline" method="POST" action="{{ route('admin.teachers.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini?')">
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
@endsection
