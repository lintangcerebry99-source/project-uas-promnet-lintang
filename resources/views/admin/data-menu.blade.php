@extends('layout.admin')

@section('title', 'Data Menu')
@section('subtitle', 'Kelola daftar minuman dan dessert yang tersedia')

@section('content')
  @include('admin._alert')

  <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <form action="{{ route('admin.menu.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px;">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control"
             placeholder="Cari nama menu...">
      <button type="submit" class="btn-custom btn-custom-secondary">
        <i class="bi bi-search"></i> Cari
      </button>
    </form>

    <a href="{{ route('admin.menu.create') }}" class="btn-custom btn-custom-primary">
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
              <td>{{ $menu->firstItem() + $loop->index }}</td>
              <td class="table-product-name">{{ $item->nama_menu }}</td>
              <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
              <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
              <td>{{ $item->stok }}</td>
              <td>
                @if ($item->stok > 0)
                  <span class="badge-table success">Tersedia</span>
                @else
                  <span class="badge-table failed">Habis</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.menu.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.menu.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.menu.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus menu {{ $item->nama_menu }}?')">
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
            <tr>
              <td colspan="7" class="text-center">Belum ada data menu.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
      {{ $menu->links() }}
    </div>
  </div>
@endsection