@extends('layouts.app')
@section('title', 'Facilities')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow">Facilities</span>
        <h1>Fasilitas sekolah</h1>
        <p>Ruang dan peralatan yang mendukung siswa belajar, berkarya, dan berkembang.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            @forelse ($facilities as $facility)
                @include('components.card', [
                    'image' => $facility->image_url,
                    'title' => $facility->name,
                    'text' => $facility->description,
                    'url' => route('facilities.show', $facility->id),
                ])
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada fasilitas.</div>
            @endforelse
        </div>
        {{ $facilities->links('vendor.pagination.schoolhub') }}
    </div>
</section>
@endsection
