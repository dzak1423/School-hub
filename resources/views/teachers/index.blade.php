@extends('layouts.app')
@section('title', 'Teachers')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow">Teachers</span>
        <h1>Guru dan tenaga pendidik</h1>
        <p>Pendidik berdedikasi yang membimbing siswa menjadi pribadi kompeten dan berkarakter.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            @forelse ($teachers as $teacher)
                <article class="card teacher">
                    <div class="card-media">
                        @if ($teacher->image_url)
                            <img src="{{ $teacher->image_url }}" alt="Foto {{ $teacher->name }}" loading="lazy">
                        @else
                            <div class="ph">no photo</div>
                        @endif
                    </div>
                    <div class="card-body">
                        <span class="tag" style="align-self:flex-start;margin-bottom:.8rem">{{ $teacher->subject }}</span>
                        <h3>{{ $teacher->name }}</h3>
                        <div class="role">{{ $teacher->position }}</div>
                        <p class="line-clamp-3">{{ $teacher->bio }}</p>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada data guru.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
