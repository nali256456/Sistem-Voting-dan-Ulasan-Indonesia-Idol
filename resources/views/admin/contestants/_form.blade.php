<style>
.form-label-admin { font-weight: 600; font-size: 0.85rem; color: var(--blue-deep); margin-bottom: 0.4rem; }
.form-control-admin {
    border: 2px solid #e2eaf8; border-radius: 10px;
    padding: 0.65rem 1rem; font-size: 0.9rem;
    transition: border-color 0.2s; color: var(--blue-deep);
}
.form-control-admin:focus { border-color: var(--blue-primary); box-shadow: 0 0 0 3px rgba(30,86,176,0.1); }
</style>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label-admin">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $contestant->name ?? '') }}"
               class="form-control-admin w-100 @error('name') is-invalid @enderror"
               placeholder="Nama kontestan" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label-admin">Asal Daerah *</label>
        <input type="text" name="origin" value="{{ old('origin', $contestant->origin ?? '') }}"
               class="form-control-admin w-100 @error('origin') is-invalid @enderror"
               placeholder="Kota, Provinsi" required>
        @error('origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label-admin">Umur *</label>
        <input type="number" name="age" value="{{ old('age', $contestant->age ?? '') }}"
               class="form-control-admin w-100 @error('age') is-invalid @enderror"
               min="15" max="35" required>
        @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label class="form-label-admin">Instagram</label>
        <input type="text" name="instagram" value="{{ old('instagram', $contestant->instagram ?? '') }}"
               class="form-control-admin w-100" placeholder="@username">
    </div>

    <div class="col-12">
        <label class="form-label-admin">Biografi</label>
        <textarea name="bio" rows="4"
                  class="form-control-admin w-100 @error('bio') is-invalid @enderror"
                  placeholder="Ceritakan tentang kontestan ini...">{{ old('bio', $contestant->bio ?? '') }}</textarea>
        @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label-admin">Foto Kontestan</label>
        @if(isset($contestant) && $contestant->photo)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $contestant->photo) }}"
                     style="width:80px;height:80px;border-radius:12px;object-fit:cover;border:2px solid var(--blue-pale);">
                <span style="font-size:0.8rem;color:#5b6e9a;margin-left:0.75rem;">Foto saat ini</span>
            </div>
        @endif
        <input type="file" name="photo" class="form-control-admin w-100" accept="image/jpg,image/jpeg,image/png">
        <div style="font-size:0.78rem;color:#5b6e9a;margin-top:0.35rem;">Format: JPG, JPEG, PNG. Maks 2MB.</div>
    </div>

    @if(isset($contestant))
    <div class="col-md-4">
        <label class="form-label-admin">Status</label>
        <select name="is_active" class="form-control-admin w-100">
            <option value="1" {{ (old('is_active', $contestant->is_active) ? 'selected' : '') }}>Aktif</option>
            <option value="0" {{ (!old('is_active', $contestant->is_active) ? 'selected' : '') }}>Nonaktif</option>
        </select>
    </div>
    @endif
</div>
