@extends('layouts.admin')
@section('title', 'Tambah Guru')
@section('heading', 'Tambah Guru')
@section('actions')
    <a href="{{ route('admin.teachers.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
@endsection

@section('content')
<form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data" class="panel">
    @csrf
    @include('admin.teachers._form')
    <div style="display:flex;gap:.7rem;margin-top:1.6rem">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.teachers.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
@endsection
