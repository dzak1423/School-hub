@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="container">
    <article class="article">
        <a href="{{ route('blog.index') }}" class="arrow-link">&larr; Semua artikel</a>
        <span class="eyebrow" style="display:block;margin-top:1.4rem">{{ $post->published_at->format('d F Y') }} &middot; {{ $post->author }}</span>
        <h1>{{ $post->title }}</h1>

        @if ($post->image_url)
            <div class="cover"><img src="{{ $post->image_url }}" alt="{{ $post->title }}"></div>
        @endif

        <p class="excerpt">{{ $post->excerpt }}</p>

        {{-- e() mencegah XSS, nl2br menjaga baris baru --}}
        <div class="body">{!! nl2br(e($post->content)) !!}</div>
    </article>
</div>
@endsection
