<div class="form-group">
    <label for="foto">Foto Profil</label>
    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" id="foto">
    <small class="text-muted">Format: jpg, jpeg, png. Maks: 2MB</small>
    @error('foto')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(isset($data->foto))
    <div class="mt-2">
        <p class="mb-1 small text-muted">Preview Foto Saat Ini:</p>
        <img src="{{ asset('storage/' . $data->foto) }}" width="150" class="img-thumbnail">
    </div>
    @endif
</div>

<div class="form-group">
    <label for="dashboard">Nama Anda</label>
    <textarea name="dashboard" class="form-control @error('dashboard') is-invalid @enderror" rows="5" placeholder="Masukkan deskripsi...">{{ old('dashboard', $data->dashboard ?? '') }}</textarea>
    @error('dashboard')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    {{-- Kode Foto dan Deskripsi Dashboard yang sudah ada tetap di atas --}}

    <div class="form-group mt-3">
        <label for="location">Lokasi (Jakarta, Indonesia)</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $data->location ?? '') }}" placeholder="Contoh: Jakarta, Indonesia">
    </div>

    <div class="form-group mt-3">
        <label for="phone">Nomor Telepon</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $data->phone ?? '') }}" placeholder="Contoh: +62 811-xxx">
    </div>

    <div class="form-group mt-3">
        <label for="email">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $data->email ?? '') }}" placeholder="Contoh: reza@email.com">
    </div>
</div>