<div class="row g-3">
    <div class="col-md-6">
        <label for="company_name" class="form-label fw-semibold">Nama Perusahaan</label>
        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name ?? '') }}"
               class="form-control @error('company_name') is-invalid @enderror" required>
        @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="tagline" class="form-label fw-semibold">Tagline</label>
        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline ?? '') }}"
               class="form-control @error('tagline') is-invalid @enderror" required>
        @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="about_story" class="form-label fw-semibold">Cerita Tentang Perusahaan</label>
        <textarea id="about_story" name="about_story" rows="4"
                  class="form-control @error('about_story') is-invalid @enderror" required>{{ old('about_story', $profile->about_story ?? '') }}</textarea>
        @error('about_story') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="vision" class="form-label fw-semibold">Visi</label>
        <textarea id="vision" name="vision" rows="3"
                  class="form-control @error('vision') is-invalid @enderror" required>{{ old('vision', $profile->vision ?? '') }}</textarea>
        @error('vision') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="mission" class="form-label fw-semibold">Misi (Satu poin per baris)</label>
        <textarea id="mission" name="mission" rows="3"
                  class="form-control @error('mission') is-invalid @enderror" required>{{ old('mission', $profile->mission ?? '') }}</textarea>
        @error('mission') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="opening_hours_weekday" class="form-label fw-semibold">Jam Buka Hari Kerja</label>
        <input type="text" id="opening_hours_weekday" name="opening_hours_weekday"
               value="{{ old('opening_hours_weekday', $profile->opening_hours_weekday ?? 'Senin - Jumat: 08.00 - 22.00 WIB') }}"
               class="form-control @error('opening_hours_weekday') is-invalid @enderror" required>
        @error('opening_hours_weekday') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="opening_hours_weekend" class="form-label fw-semibold">Jam Buka Akhir Pekan</label>
        <input type="text" id="opening_hours_weekend" name="opening_hours_weekend"
               value="{{ old('opening_hours_weekend', $profile->opening_hours_weekend ?? 'Sabtu - Minggu: 09.00 - 23.00 WIB') }}"
               class="form-control @error('opening_hours_weekend') is-invalid @enderror" required>
        @error('opening_hours_weekend') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="address" class="form-label fw-semibold">Alamat</label>
        <textarea id="address" name="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $profile->address ?? '') }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold">Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone ?? '') }}"
                       class="form-control @error('phone') is-invalid @enderror" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $profile->email ?? '') }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="instagram" class="form-label fw-semibold">Instagram</label>
                <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $profile->instagram ?? '@ruangseduh') }}"
                       class="form-control @error('instagram') is-invalid @enderror">
                @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label fw-semibold">Foto Tentang Kami (Opsional)</label>
        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_active" name="is_active" value="1"
                   class="form-check-input" @checked(old('is_active', $profile->is_active ?? true))>
            <label for="is_active" class="form-check-label fw-semibold">Jadikan Profil Aktif di Website</label>
        </div>
    </div>

    @if (isset($profile) && $profile->image)
        <div class="col-12">
            <div class="small text-muted mb-1">Foto Saat Ini:</div>
            <img src="{{ $profile->imageUrl('images/tentang.jpg') }}" alt="{{ $profile->company_name }}" class="rounded-3 border" style="height: 110px; object-fit: cover;">
        </div>
    @endif
</div>
