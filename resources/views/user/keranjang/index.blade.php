@extends('layout.user')

@section('title', 'Keranjang — Cery Coffee')

@section('content')
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold text-cery-brown mb-4">Keranjang Pesanan</h1>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (empty($keranjang))
      <div class="card shadow-sm"><div class="card-body text-center py-5">
        <i class="bi bi-bag display-6 text-muted"></i>
        <p class="mt-3 mb-3">Keranjang masih kosong.</p>
        <a href="{{ route('user.katalog-menu') }}" class="btn btn_one">Lihat Menu</a>
      </div></div>
    @else
      @php
        $totalHarga = 0;
      @endphp

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="card shadow-sm">
            <div class="card-body p-0">
              @foreach ($keranjang as $id => $item)
                @php
                  $subtotal = $item['harga'] * $item['jumlah'];
                  $totalHarga += $subtotal;
                @endphp
                <div class="d-flex gap-3 align-items-center p-3 border-bottom">
                  <img src="{{ $item['gambar'] }}" alt="{{ $item['nama_menu'] }}"
                       class="rounded" style="width:90px;height:90px;object-fit:cover">
                  <div class="flex-grow-1">
                    <h2 class="h6 mb-1">{{ $item['nama_menu'] }}</h2>
                    <div class="text-muted small">Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                    <strong class="d-block mt-1">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>

                    <form action="{{ route('user.keranjang.update', $id) }}" method="POST" class="d-flex gap-2 mt-2">
                      @csrf
                      @method('PATCH')
                      <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1"
                             class="form-control form-control-sm" style="width:90px">
                      <button type="submit" class="btn btn-outline-secondary btn-sm">Ubah</button>
                    </form>
                  </div>

                  <form action="{{ route('user.keranjang.hapus', $id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card shadow-sm"><div class="card-body">
            <h2 class="h5">Data Reservasi</h2>
            <form action="{{ route('user.checkout') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label">Tanggal kunjungan</label>
                <input type="date" name="tanggal_reservasi" value="{{ old('tanggal_reservasi') }}"
                       min="{{ now()->toDateString() }}" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Jam kedatangan</label>
                <input type="time" name="jam_reservasi" value="{{ old('jam_reservasi') }}"
                       class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Jumlah orang</label>
                <input type="number" name="jumlah_orang" value="{{ old('jumlah_orang', 2) }}"
                       min="1" max="20" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Area meja</label>
                <select name="area_meja" class="form-select" required>
                  <option value="">Pilih area</option>
                  <option value="Indoor" @selected(old('area_meja') === 'Indoor')>Indoor</option>
                  <option value="Outdoor" @selected(old('area_meja') === 'Outdoor')>Outdoor</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
              </div>

              @if ($errors->any())
                <div class="alert alert-danger">
                  @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
              @endif

              <div class="d-flex justify-content-between border-top pt-3">
                <strong>Total</strong>
                <strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>
              </div>
              <button type="submit" class="btn btn_one w-100 mt-3">Buat Reservasi</button>
            </form>
          </div></div>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
