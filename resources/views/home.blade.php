@extends('layouts.app')
@section('title', 'Home')

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="container">
        <div>
            <span class="eyebrow">SMK Informatika Pesat</span>
            <h1>Informasi sekolah dalam <span class="hl">satu platform.</span></h1>
            <p class="lead">
                SchoolHub menampilkan program keahlian, guru, fasilitas, kegiatan, dan artikel terbaru
                agar calon siswa dan orang tua mudah mengenal sekolah kami.
            </p>
            <div class="hero-actions">
                <a href="{{ route('programs.index') }}" class="btn btn-primary">Lihat Program</a>
                <a href="{{ route('about') }}" class="btn btn-ghost">Tentang Sekolah</a>
            </div>
        </div>
        <div class="frame"><img src="{{ asset('images/seed/hero.svg') }}" alt="Ilustrasi kegiatan belajar pemrograman"></div>
    </div>
</section>

{{-- Statistik --}}
<section class="container">
    <div class="stats">
        <div class="stat"><b>{{ $stats['programs'] }}</b><span>Program</span></div>
        <div class="stat"><b>{{ $stats['teachers'] }}</b><span>Guru</span></div>
        <div class="stat"><b>{{ $stats['facilities'] }}</b><span>Fasilitas</span></div>
        <div class="stat"><b>{{ $stats['activities'] }}</b><span>Kegiatan</span></div>
    </div>
</section>

{{-- Program unggulan --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Program Unggulan</span><h2>Pilih jalur keahlianmu</h2></div>
            <a href="{{ route('programs.index') }}" class="arrow-link">Semua program &rarr;</a>
        </div>
        <div class="grid grid-3">
            @forelse ($programs as $program)
                @include('components.card', [
                    'image' => $program->image_url,
                    'title' => $program->name,
                    'text' => $program->description,
                    'url' => route('programs.show', $program->id),
                    'tag' => '<span class="tag">'.e($program->code).'</span>',
                ])
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada program.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Artikel terbaru --}}
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Latest News</span><h2>Artikel terbaru</h2></div>
            <a href="{{ route('blog.index') }}" class="arrow-link">Semua artikel &rarr;</a>
        </div>
        <div class="grid grid-3">
            @forelse ($posts as $post)
                @include('components.card', [
                    'image' => $post->image_url,
                    'title' => $post->title,
                    'text' => $post->excerpt,
                    'url' => route('blog.show', $post->id),
                    'meta' => $post->published_at->format('d M Y'),
                    'label' => 'Baca',
                ])
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada artikel.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Kegiatan terbaru --}}
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Activities</span><h2>Kegiatan sekolah</h2></div>
            <a href="{{ route('activities.index') }}" class="arrow-link">Semua kegiatan &rarr;</a>
        </div>
        <div class="grid grid-3">
            @forelse ($activities as $activity)
                @include('components.card', [
                    'image' => $activity->image_url,
                    'title' => $activity->title,
                    'text' => $activity->description,
                    'url' => route('activities.show', $activity->id),
                    'meta' => $activity->location,
                    'tag' => '<span class="tag tag-amber">'.$activity->activity_date->format('d M Y').'</span>',
                ])
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada kegiatan.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="container">
    <div class="cta">
        <h2>Ingin tahu lebih banyak?</h2>
        <p class="muted" style="max-width:52ch;margin-inline:auto">Kenali sejarah, visi, dan misi SMK Informatika Pesat.</p>
        <a href="{{ route('about') }}" class="btn btn-primary">Tentang Kami</a>
    </div>
</section>
@endsection
