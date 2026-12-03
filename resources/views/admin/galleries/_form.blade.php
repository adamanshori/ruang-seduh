<div class="row g-3">
    <div class="col-md-6">
        <label for="title" class="form-label fw-semibold">Judul Foto</label>
        <input type="text" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label fw-semibold">Kategori</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $gallery->category ?? 'Suasana') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label for="image" class="form-label fw-semibold">Upload Foto {{ isset($gallery) ? '(Kosongkan jika tidak diganti)' : '' }}</label>
        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror" {{ isset($gallery) ? '' : 'required' }}>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_featured" name="is_featured" value="1"
                   class="form-check-input" @checked(old('is_featured', $gallery->is_featured ?? false))>
            <label for="is_featured" class="form-check-label fw-semibold">Tampilkan di Beranda</label>
        </div>
    </div>

    @if (isset($gallery) && $gallery->image)
        <div class="col-12">
            <div class="small text-muted mb-1">Foto Saat Ini:</div>
            <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" class="rounded-3 border" style="height: 120px; object-fit: cover;">
        </div>
    @endif

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Keterangan (Opsional)</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
