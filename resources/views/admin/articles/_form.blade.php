<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label fw-semibold">Judul Artikel</label>
        <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="category" class="form-label fw-semibold">Kategori</label>
        <input type="text" id="category" name="category" value="{{ old('category', $article->category ?? 'Cerita Kopi') }}"
               class="form-control @error('category') is-invalid @enderror" required>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="slug" class="form-label fw-semibold">Slug (Opsional, otomatis dari judul)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $article->slug ?? '') }}"
               class="form-control @error('slug') is-invalid @enderror">
        @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label fw-semibold">Gambar Artikel (Opsional)</label>
        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if (isset($article) && $article->image)
        <div class="col-12">
            <div class="small text-muted mb-1">Gambar Saat Ini:</div>
            <img src="{{ $article->imageUrl('images/tentang.jpg') }}" alt="{{ $article->title }}" class="rounded-3 border" style="height: 110px; object-fit: cover;">
        </div>
    @endif

    <div class="col-12">
        <label for="excerpt" class="form-label fw-semibold">Ringkasan (Opsional)</label>
        <textarea id="excerpt" name="excerpt" rows="2"
                  class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
        @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="content" class="form-label fw-semibold">Isi Artikel</label>
        <textarea id="content" name="content" rows="7"
                  class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content ?? '') }}</textarea>
        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="published_at" class="form-label fw-semibold">Tanggal Terbit (Opsional)</label>
        <input type="date" id="published_at" name="published_at"
               value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d') : '') }}"
               class="form-control @error('published_at') is-invalid @enderror">
        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_published" name="is_published" value="1"
                   class="form-check-input" @checked(old('is_published', $article->is_published ?? true))>
            <label for="is_published" class="form-check-label fw-semibold">Terbitkan di Website</label>
        </div>
    </div>
</div>
