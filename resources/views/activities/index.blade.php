@extends('layouts.app')
@section('title', 'Activities')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow">Activities</span>
        <h1>Kegiatan sekolah</h1>
        <p>Lomba, kunjungan, pentas, dan kegiatan lain yang membentuk pengalaman belajar di luar kelas.</p>
    </div>
</section>

<section class="section">
    <div class="container">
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
        {{ $activities->links('vendor.pagination.schoolhub') }}
    </div>
</section>
@endsection
