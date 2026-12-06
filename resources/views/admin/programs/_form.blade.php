@php $item = $program ?? null; @endphp

@if ($errors->any())
    <div class="errors" role="alert">Periksa kembali isian Anda:<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="form">
    <div class="field">
        <label for="name">Nama program</label>
        <input type="text" id="name" name="name" value="{{ old('name', $item?->name) }}">
        @error('name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="code">Kode (contoh: RPL)</label>
        <input type="text" id="code" name="code" value="{{ old('code', $item?->code) }}">
        @error('code')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="5">{{ old('description', $item?->description) }}</textarea>
        @error('description')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
                <option value="1" @selected((string) (int) old('status', $item?->status ?? 1) === '1')>Aktif</option>
                <option value="0" @selected((string) (int) old('status', $item?->status ?? 1) === '0')>Nonaktif</option>
            </select>
        @error('status')<div class="err">{{ $message }}</div>@enderror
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
