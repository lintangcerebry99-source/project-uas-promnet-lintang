@php($menu = $menu ?? null)

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Kategori</label>
    <select name="kategori_menu_id" class="form-select" required>
      <option value="">Pilih kategori</option>
      @foreach ($kategori as $item)
        <option value="{{ $item->id }}" @selected(old('kategori_menu_id', $menu?->kategori_menu_id) == $item->id)>{{ $item->nama_kategori }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Nama Menu</label>
    <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu?->nama_menu) }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Harga</label>
    <input type="number" name="harga" value="{{ old('harga', $menu?->harga) }}" class="form-control" min="0" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Stok</label>
    <input type="number" name="stok" value="{{ old('stok', $menu?->stok ?? 10) }}" class="form-control" min="0" required>
  </div>
  <div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $menu?->deskripsi) }}</textarea>
  </div>
  <div class="col-12">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control" accept="image/*">
  </div>
</div>

@if ($errors->any())
  <div class="alert alert-danger mt-3">
    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
  </div>
@endif

<div class="d-flex gap-2 mt-4">
  <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
  <a href="{{ route('admin.data-menu') }}" class="btn-custom btn-custom-secondary">Batal</a>
</div>
