{{-- Kartu serbaguna.
     Variabel: $image (url), $title, $text, $url, $tag (opsional), $meta (opsional), $label (opsional) --}}
<article class="card">
    <a href="{{ $url }}" class="card-media" tabindex="-1" aria-hidden="true">
        @if (!empty($image))
            <img src="{{ $image }}" alt="" loading="lazy">
        @else
            <div class="ph">no image</div>
        @endif
    </a>
    <div class="card-body">
        @if (!empty($tag))
            <div style="margin-bottom:.7rem">{!! $tag !!}</div>
        @endif
        <h3><a href="{{ $url }}" style="color:inherit;text-decoration:none">{{ $title }}</a></h3>
        <p class="line-clamp-3">{{ \Illuminate\Support\Str::limit($text, 130) }}</p>
        <div class="card-foot">
            <span class="muted" style="font-size:.85rem">{{ $meta ?? '' }}</span>
            <a href="{{ $url }}" class="arrow-link">{{ $label ?? 'Selengkapnya' }} &rarr;</a>
        </div>
    </div>
</article>
