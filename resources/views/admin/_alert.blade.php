@if (session('success'))
  <div class="alert alert-success alert-dismissible fade show text-start" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
@endif

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <label for="nama_menu" class="form-label">Nama Menu</label>
    <input type="text" id="nama_menu" name="nama_menu"
           value="{{ old('nama_menu', $menu->nama_menu) }}"
           class="form-control @error('nama_menu') is-invalid @enderror">
    @error('nama_menu')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="kategori_menu_id" class="form-label">Kategori</label>
    <select id="kategori_menu_id" name="kategori_menu_id"
            class="form-select @error('kategori_menu_id') is-invalid @enderror">
      <option value="">-- Pilih kategori --</option>
      @foreach ($kategori as $item)
        <option value="{{ $item->id }}"
          @selected(old('kategori_menu_id', $menu->kategori_menu_id) == $item->id)>
          {{ $item->nama_kategori }}
        </option>
      @endforeach
    </select>
    @error('kategori_menu_id')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="harga" class="form-label">Harga (Rp)</label>
    <input type="number" id="harga" name="harga" min="1000"
           value="{{ old('harga', $menu->harga) }}"
           class="form-control @error('harga') is-invalid @enderror">
    @error('harga')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="stok" class="form-label">Stok</label>
    <input type="number" id="stok" name="stok" min="0"
           value="{{ old('stok', $menu->stok) }}"
           class="form-control @error('stok') is-invalid @enderror">
    @error('stok')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-12">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
    @error('deskripsi')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="gambar" class="form-label">Foto Menu (opsional, JPG/PNG maks 2 MB)</label>
    <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
           class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if ($menu->exists)
      <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}"
           class="img-thumbnail mt-2" style="max-height: 120px;">
    @endif
  </div>
</div>