@php $item = $activity ?? null; @endphp

@if ($errors->any())
    <div class="errors" role="alert">Periksa kembali isian Anda:<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="form">
    <div class="field">
        <label for="title">Judul kegiatan</label>
        <input type="text" id="title" name="title" value="{{ old('title', $item?->title) }}">
        @error('title')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="5">{{ old('description', $item?->description) }}</textarea>
        @error('description')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="activity_date">Tanggal kegiatan</label>
        <input type="date" id="activity_date" name="activity_date" value="{{ old('activity_date', $item?->activity_date?->format('Y-m-d')) }}">
        @error('activity_date')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="location">Lokasi</label>
        <input type="text" id="location" name="location" value="{{ old('location', $item?->location) }}">
        @error('location')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="image">Gambar</label>
        <input type="file" id="image" name="image" accept="image/*">
            <div class="hint">JPG, PNG, WEBP, GIF, atau SVG. Maksimal 2 MB. Boleh dikosongkan.</div>
            @if ($item?->image_url)
                <div class="current"><img src="{{ $item->image_url }}" alt=""> Gambar saat ini. Pilih file baru untuk menggantinya.</div>
            @endif
        @error('image')<div class="err">{{ $message }}</div>@enderror
    </div>
</div>
