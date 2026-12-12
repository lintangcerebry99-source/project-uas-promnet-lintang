@extends('layout.user')

@section('title', 'Katalog Menu — Cafe Cery')

@section('content')
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold text-cery-brown mb-4">Menu Dessert & Drinks</h1>

    @if ($menu->isEmpty())
      <div class="alert alert-light border">Belum ada menu yang tersedia.</div>
    @else
      <div class="row g-4">
        @foreach ($menu as $item)
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
              @if ($item->gambar)
                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->nama_menu }}" style="height:180px;object-fit:cover">
              @endif
              <div class="card-body">
                <span class="badge bg-secondary mb-2">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                <h2 class="h5 card-title">{{ $item->nama_menu }}</h2>
                <p class="card-text text-muted small">{{ $item->deskripsi }}</p>
                <div class="d-flex justify-content-between align-items-center">
                  <strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                  <span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                    {{ $item->stok > 0 ? 'Tersedia' : 'Habis' }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
