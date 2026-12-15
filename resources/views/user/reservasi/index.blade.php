@extends('layout.user')

@section('title', 'Reservasi Saya - Cery Coffee')

@section('content')
  <section class="py-5">
    <div class="container">
      <h2 class="fw-bold text-cery-brown mb-1">Reservasi Saya</h2>
      <p class="text-muted mb-4">Riwayat reservasi atas nama <strong>{{ Auth::user()->name }}</strong>.</p>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @forelse ($reservasi as $item)
        <div class="card border-0 shadow-sm p-4 mb-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <span class="badge bg-secondary">{{ $item->kode_reservasi }}</span>
              <strong class="ms-2">{{ $item->tanggal_reservasi }} ({{ $item->jam_reservasi }})</strong>
              <span class="text-muted ms-2">| {{ $item->area_meja }} ({{ $item->jumlah_orang }} org)</span>
            </div>
            <span class="badge bg-warning text-dark">{{ $item->status }}</span>
          </div>

          <ul class="mb-2">
            @foreach ($item->detail as $det)
              <li>{{ $det->menu->nama_menu ?? 'Menu' }} — {{ $det->jumlah }}x (Rp {{ number_format($det->subtotal, 0, ',', '.') }})</li>
            @endforeach
          </ul>

          <div class="fw-bold text-cery-brown">
            Total Bayar: Rp {{ number_format($item->total_harga, 0, ',', '.') }}
          </div>
        </div>
      @empty
        <div class="card border-0 shadow-sm p-5 text-center">
          <p class="text-muted mb-3">Belum ada riwayat reservasi.</p>
          <div>
            <a href="{{ route('user.katalog-menu') }}" class="btn btn_one">Lihat Katalog Menu</a>
          </div>
        </div>
      @endforelse
    </div>
  </section>
@endsection