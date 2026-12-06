@extends('layouts.app')
@section('title', 'Blog')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow">Blog</span>
        <h1>Artikel dan berita</h1>
        <p>Informasi, prestasi, dan cerita terbaru dari SMK Informatika Pesat.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            @forelse ($posts as $post)
                @include('components.card', [
                    'image' => $post->image_url,
                    'title' => $post->title,
                    'text' => $post->excerpt,
                    'url' => route('blog.show', $post->id),
                    'meta' => $post->published_at->format('d M Y').'  ·  '.$post->author,
                    'label' => 'Baca',
                ])
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada artikel.</div>
            @endforelse
        </div>
        {{ $posts->links('vendor.pagination.schoolhub') }}
    </div>
</section>
@endsection
