<form class="property-form" action="{{ $editing ? route('dashboard.properties.update', $property) : route('dashboard.properties.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <label class="field field--wide">
            <span>Nama properti</span>
            <input type="text" name="title" value="{{ old('title', $property->title) }}" maxlength="120" required>
            @error('title')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field field--wide">
            <span>Lokasi</span>
            <input type="text" name="location" value="{{ old('location', $property->location) }}" maxlength="120" placeholder="Contoh: SCBD, Jakarta Selatan" required>
            @error('location')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span>Harga (Rupiah)</span>
            <input type="number" name="price" value="{{ old('price', $property->price) }}" min="1" step="1" placeholder="12500000000" required>
            <small class="field-hint">Masukkan angka tanpa titik.</small>
            @error('price')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span>Luas interior (m²)</span>
            <input type="number" name="area_sqm" value="{{ old('area_sqm', $property->area_sqm) }}" min="1" step="1" required>
            @error('area_sqm')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span>Kamar tidur</span>
            <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms ?? 1) }}" min="0" max="30" required>
            @error('bedrooms')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span>Kamar mandi</span>
            <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms ?? 1) }}" min="0" max="30" required>
            @error('bathrooms')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field field--wide">
            <span>Ringkasan singkat</span>
            <input type="text" name="excerpt" value="{{ old('excerpt', $property->excerpt) }}" maxlength="180" placeholder="Satu kalimat tentang karakter hunian">
            @error('excerpt')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field field--wide">
            <span>Foto properti @if (!$editing)<small>(wajib)</small>@else<small>(pilih foto baru jika ingin mengganti)</small>@endif</span>
            <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-cover-input @if (!$editing) required @endif>
            <small class="field-hint">Format JPG, PNG, atau WEBP · Maksimal 5 MB.</small>
            @error('cover_image')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <figure class="cover-preview field--wide">
            <img src="{{ $property->cover_image_url }}" alt="Pratinjau foto {{ $property->title }}" data-cover-preview>
            <figcaption>Foto ini tampil pada kartu dan halaman detail properti.</figcaption>
        </figure>
        <label class="field field--wide">
            <span>Deskripsi</span>
            <textarea name="description" rows="6" minlength="20" maxlength="5000" required>{{ old('description', $property->description) }}</textarea>
            @error('description')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span>Status listing</span>
            <select name="status" required>
                <option value="published" @selected(old('status', $property->status ?? 'published') === 'published')>Published</option>
                <option value="draft" @selected(old('status', $property->status) === 'draft')>Draft</option>
            </select>
            @error('status')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label class="check-field check-field--panel">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $property->is_featured))>
            <span>Tandai sebagai Maison Selection</span>
        </label>
    </div>

    @if ($errors->any())
        <div class="form-alert" role="alert">Periksa kembali kolom yang ditandai sebelum menyimpan.</div>
    @endif

    <div class="form-actions">
        <button class="btn btn-fill" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan properti' }} <span aria-hidden="true">↗</span></button>
        <a class="btn btn-border" href="{{ route('dashboard.properties.index') }}">Batal</a>
    </div>
</form>