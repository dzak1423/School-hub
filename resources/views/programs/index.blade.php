@extends('layouts.app')
@section('title', 'Programs')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow">Programs</span>
        <h1>Program keahlian</h1>
        <p>Pilih jurusan sesuai minat dan bakatmu. Setiap program dirancang bersama praktisi industri.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            @forelse ($programs as $program)
                @include('components.card', [
                    'image' => $program->image_url,
                    'title' => $program->name,
                    'text' => $program->description,
                    'url' => route('programs.show', $program->id),
                    'tag' => '<span class="tag">'.e($program->code).'</span> '
                        .($program->status ? '' : '<span class="tag tag-off">Segera hadir</span>'),
                ])
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada program.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
