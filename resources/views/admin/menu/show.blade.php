@extends('layout.admin')

@section('title', 'Detail Menu')
@section('subtitle', 'Informasi lengkap menu Cery Coffee')

@section('content')
  <div class="table-card-custom p-4 text-start">
    <h4 class="mb-3">{{ $menu->nama_menu }}</h4>

    @if ($menu->gambar)
      <img src="{{ asset('storage/' . $menu->gambar) }}" alt="Gambar {{ $menu->nama_menu }}"
           class="img-thumbnail mb-3" style="max-height: 220px;">
    @endif

    <table class="table table-bordered" style="max-width: 560px;">
      <tr>
        <th style="width: 180px;">Kategori</th>
        <td>{{ $menu->kategori->nama_kategori ?? '-' }}</td>
      </tr>
      <tr>
        <th>Harga</th>
        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <th>Stok</th>
        <td>
          {{ $menu->stok }}
          @if ($menu->stok > 0)
            <span class="badge-table success ms-2">Tersedia</span>
          @else
            <span class="badge-table failed ms-2">Habis</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Deskripsi</th>
        <td>{{ $menu->deskripsi ?: '-' }}</td>
      </tr>
    </table>

    <div class="d-flex gap-2 mt-3">
      <a href="{{ route('admin.menu.edit', $menu) }}" class="btn-custom btn-custom-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.menu.index') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection