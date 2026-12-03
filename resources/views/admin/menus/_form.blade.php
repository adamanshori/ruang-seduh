<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Nama Menu</label>
        <input type="text" id="name" name="name" value="{{ old('name', $menu->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="category" class="form-label fw-semibold">Kategori</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $menu->category ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="serving" class="form-label fw-semibold">Penyajian</label>
        <select id="serving" name="serving" class="form-select @error('serving') is-invalid @enderror" required>
            @foreach ($servings as $serving)
                <option value="{{ $serving }}" @selected(old('serving', $menu->serving ?? '-') === $serving)>{{ $serving }}</option>
            @endforeach
        </select>
        @error('serving') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" id="price" name="price" min="0" value="{{ old('price', $menu->price ?? '') }}"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-5">
        <label for="image" class="form-label fw-semibold">Foto Menu {{ isset($menu) ? '(Kosongkan jika tidak diganti)' : '' }}</label>
        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror" {{ isset($menu) ? '' : 'required' }}>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_best_seller" name="is_best_seller" value="1"
                   class="form-check-input" @checked(old('is_best_seller', $menu->is_best_seller ?? false))>
            <label for="is_best_seller" class="form-check-label fw-semibold">Tandai Best Seller</label>
        </div>
    </div>

    @if (isset($menu) && $menu->image)
        <div class="col-12">
            <div class="small text-muted mb-1">Foto Saat Ini:</div>
            <img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}" class="rounded-3 border" style="height: 110px; object-fit: cover;">
        </div>
    @endif

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $menu->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
