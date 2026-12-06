@extends('layouts.app')
@section('title', $activity->title)

@section('content')
<div class="container">
    <div class="detail">
        <div>
            <a href="{{ route('activities.index') }}" class="arrow-link">&larr; Semua kegiatan</a>
            <h1 style="margin-top:1rem">{{ $activity->title }}</h1>
            <p class="muted" style="font-size:1.1rem">{{ $activity->description }}</p>
            <dl>
                <dt>Tanggal</dt><dd>{{ $activity->activity_date->format('d F Y') }}</dd>
                <dt>Lokasi</dt><dd>{{ $activity->location }}</dd>
            </dl>
            <a href="{{ route('activities.index') }}" class="btn btn-ghost">Kembali</a>
        </div>
        <div class="frame">
            @if ($activity->image_url)
                <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}">
            @else
                <div class="ph">no image</div>
            @endif
        </div>
    </div>
</div>
@endsection
