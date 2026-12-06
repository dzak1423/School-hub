@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="kpis">
    <div class="kpi"><i class="fa-solid fa-book-open"></i><b>{{ $counts['programs'] }}</b><span>Programs</span></div>
    <div class="kpi"><i class="fa-solid fa-chalkboard-user"></i><b>{{ $counts['teachers'] }}</b><span>Teachers</span></div>
    <div class="kpi"><i class="fa-solid fa-school"></i><b>{{ $counts['facilities'] }}</b><span>Facilities</span></div>
    <div class="kpi"><i class="fa-solid fa-calendar-days"></i><b>{{ $counts['activities'] }}</b><span>Activities</span></div>
    <div class="kpi"><i class="fa-solid fa-newspaper"></i><b>{{ $counts['posts'] }}</b><span>Posts</span></div>
</div>

<div class="grid grid-2">
    <div class="panel">
        <h3>Tambah data</h3>
        <div class="quick">
            <a class="btn btn-ghost" href="{{ route('admin.programs.create') }}"><i class="fa-solid fa-plus"></i> Program</a>
            <a class="btn btn-ghost" href="{{ route('admin.teachers.create') }}"><i class="fa-solid fa-plus"></i> Guru</a>
            <a class="btn btn-ghost" href="{{ route('admin.facilities.create') }}"><i class="fa-solid fa-plus"></i> Fasilitas</a>
            <a class="btn btn-ghost" href="{{ route('admin.activities.create') }}"><i class="fa-solid fa-plus"></i> Kegiatan</a>
            <a class="btn btn-primary" style="grid-column:1/-1;justify-content:center" href="{{ route('admin.posts.create') }}"><i class="fa-solid fa-plus"></i> Artikel Blog</a>
        </div>
    </div>

    <div class="panel">
        <h3>Artikel terbaru</h3>
        <ul class="recent">
            @forelse ($latestPosts as $post)
                <li>
                    <span>{{ $post->title }}</span>
                    <span class="tag {{ $post->status ? '' : 'tag-off' }}">{{ $post->status ? 'Publik' : 'Draft' }}</span>
                </li>
            @empty
                <li class="muted">Belum ada artikel.</li>
            @endforelse
        </ul>
    </div>

    <div class="panel" style="grid-column:1/-1">
        <h3>Kegiatan mendatang dan terbaru</h3>
        <ul class="recent">
            @forelse ($latestActivities as $activity)
                <li><span>{{ $activity->title }}</span><span class="muted">{{ $activity->activity_date->format('d M Y') }} &middot; {{ $activity->location }}</span></li>
            @empty
                <li class="muted">Belum ada kegiatan.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
