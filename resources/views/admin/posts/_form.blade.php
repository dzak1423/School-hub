@php $item = $post ?? null; @endphp

@if ($errors->any())
    <div class="errors" role="alert">Periksa kembali isian Anda:<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="form">
    <div class="field">
        <label for="title">Judul artikel</label>
        <input type="text" id="title" name="title" value="{{ old('title', $item?->title) }}">
        @error('title')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="excerpt">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="5">{{ old('excerpt', $item?->excerpt) }}</textarea>
        @error('excerpt')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="content">Isi artikel</label>
        <textarea id="content" name="content" rows="12">{{ old('content', $item?->content) }}</textarea>
        @error('content')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="author">Penulis</label>
        <input type="text" id="author" name="author" value="{{ old('author', $item?->author) }}">
        @error('author')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="published_at">Tanggal publikasi</label>
        <input type="date" id="published_at" name="published_at" value="{{ old('published_at', $item?->published_at?->format('Y-m-d')) }}">
        @error('published_at')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
                <option value="1" @selected((string) (int) old('status', $item?->status ?? 1) === '1')>Dipublikasikan</option>
                <option value="0" @selected((string) (int) old('status', $item?->status ?? 1) === '0')>Draft</option>
            </select>
        @error('status')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="image">Gambar sampul</label>
        <input type="file" id="image" name="image" accept="image/*">
            <div class="hint">JPG, PNG, WEBP, GIF, atau SVG. Maksimal 2 MB. Boleh dikosongkan.</div>
            @if ($item?->image_url)
                <div class="current"><img src="{{ $item->image_url }}" alt=""> Gambar saat ini. Pilih file baru untuk menggantinya.</div>
            @endif
        @error('image')<div class="err">{{ $message }}</div>@enderror
    </div>
</div>
