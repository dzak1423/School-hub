@extends('layouts.app')
@section('title', $program->name)

@section('content')
<div class="container">
    <div class="detail">
        <div>
            <a href="{{ route('programs.index') }}" class="arrow-link">&larr; Semua program</a>
            <h1 style="margin-top:1rem">{{ $program->name }}</h1>
            <p class="muted" style="font-size:1.1rem">{{ $program->description }}</p>

            <dl>
                <dt>Kode</dt><dd><span class="tag">{{ $program->code }}</span></dd>
                <dt>Status</dt>
                <dd>
                    @if ($program->status)
                        <span class="tag">Aktif</span>
                    @else
                        <span class="tag tag-off">Belum dibuka</span>
                    @endif
                </dd>
            </dl>

            <a href="{{ route('programs.index') }}" class="btn btn-ghost">Kembali</a>
        </div>
        <div class="frame">
            @if ($program->image_url)
                <img src="{{ $program->image_url }}" alt="{{ $program->name }}">
            @else
                <div class="ph">no image</div>
            @endif
        </div>
    </div>
</div>
@endsection
