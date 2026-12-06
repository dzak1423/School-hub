@extends('layouts.app')
@section('title', $facility->name)

@section('content')
<div class="container">
    <div class="detail">
        <div>
            <a href="{{ route('facilities.index') }}" class="arrow-link">&larr; Semua fasilitas</a>
            <span class="eyebrow" style="display:block;margin-top:1.2rem">Fasilitas Sekolah</span>
            <h1>{{ $facility->name }}</h1>
            <p class="muted" style="font-size:1.1rem">{{ $facility->description }}</p>
            <a href="{{ route('facilities.index') }}" class="btn btn-ghost">Kembali</a>
        </div>
        <div class="frame">
            @if ($facility->image_url)
                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}">
            @else
                <div class="ph">no image</div>
            @endif
        </div>
    </div>
</div>
@endsection
