@php $item = $teacher ?? null; @endphp

@if ($errors->any())
    <div class="errors" role="alert">Periksa kembali isian Anda:<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="form">
    <div class="field">
        <label for="name">Nama guru</label>
        <input type="text" id="name" name="name" value="{{ old('name', $item?->name) }}">
        @error('name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="position">Jabatan</label>
        <input type="text" id="position" name="position" value="{{ old('position', $item?->position) }}">
        @error('position')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="subject">Mata pelajaran</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject', $item?->subject) }}">
        @error('subject')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="bio">Biografi singkat</label>
        <textarea id="bio" name="bio" rows="5">{{ old('bio', $item?->bio) }}</textarea>
        @error('bio')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="photo">Foto</label>
        <input type="file" id="photo" name="photo" accept="image/*">
            <div class="hint">JPG, PNG, WEBP, GIF, atau SVG. Maksimal 2 MB. Boleh dikosongkan.</div>
            @if ($item?->image_url)
                <div class="current"><img src="{{ $item->image_url }}" alt=""> Gambar saat ini. Pilih file baru untuk menggantinya.</div>
            @endif
        @error('photo')<div class="err">{{ $message }}</div>@enderror
    </div>
</div>
