@extends('layout.user')

@section('title', 'Katalog Menu — Cery Coffee')

@section('content')
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold text-cery-brown mb-4">Menu Dessert & Drinks</h1>

        @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <a href="{{ route('user.keranjang.index') }}" class="fw-bold text-decoration-underline ms-2">Lihat Keranjang</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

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
                <div class="mt-3">
                  @if ($item->stok > 0)
                    <form action="{{ route('user.keranjang.tambah', $item) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn_one btn-sm w-100">
                        <i class="bi bi-bag-plus me-1"></i> Tambah ke Keranjang
                      </button>
                    </form>
                  @else
                    <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                      Stok Habis
                    </button>
                  @endif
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
