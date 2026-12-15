@extends('layout.user')

@section('title', 'Buat Reservasi — Cery Coffee')

@section('content')
<section class="py-5">
  <div class="container" style="max-width:720px">
    <h1 class="h3 fw-bold text-cery-brown mb-4">Buat Reservasi</h1>
    <div class="card shadow-sm"><div class="card-body p-4">
      <form action="{{ route('user.reservasi.store') }}" method="POST">
        @csrf
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Nama Pemesan</label>
            <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', auth()->user()->name) }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" min="{{ now()->toDateString() }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Waktu</label>
            <input type="time" name="waktu" class="form-control" value="{{ old('waktu') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jumlah Orang</label>
            <input type="number" name="jumlah_orang" class="form-control" value="{{ old('jumlah_orang', 2) }}" min="1" max="20" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Lokasi Meja</label>
            <select name="lokasi_meja" class="form-select" required>
              <option value="">Pilih lokasi</option>
              <option value="Indoor" @selected(old('lokasi_meja') === 'Indoor')>Indoor</option>
              <option value="Outdoor" @selected(old('lokasi_meja') === 'Outdoor')>Outdoor</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
          </div>
        </div>

        @if ($errors->any())
          <div class="alert alert-danger mt-3">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
          </div>
        @endif

        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-dark">Simpan Reservasi</button>
          <a href="{{ route('user.reservasi.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div></div>
  </div>
</section>
@endsection
