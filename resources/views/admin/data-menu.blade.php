@extends('layout.admin')

@section('title', 'Data Menu Cafe Cery')
@section('subtitle', 'Kelola daftar minuman dan dessert yang tersedia')

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.data-menu.create') }}" class="btn-custom btn-custom-primary btn-custom-sm">
      <i class="bi bi-plus-lg"></i> Tambah Menu
    </a>
  </div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($menu as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->nama_menu }}</td>
              <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
              <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
              <td>{{ $item->stok }}</td>
              <td>
                <span class="badge-table {{ $item->stok > 0 ? 'success' : 'failed' }}">
                  {{ $item->stok > 0 ? 'Tersedia' : 'Habis' }}
                </span>
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.data-menu.edit', $item) }}" class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.data-menu.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center">Belum ada data menu.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection