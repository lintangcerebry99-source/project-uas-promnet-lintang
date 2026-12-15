@extends('layout.admin')

@section('title', 'Data Reservasi & Transaksi')
@section('subtitle', 'Pantau pesanan menu dan jadwal reservasi meja pelanggan Cery Coffee')

@section('content')
  @include('admin._alert')

  <div class="table-card-custom text-start">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode & Pelanggan</th>
            <th>Jadwal & Meja</th>
            <th>Rincian Menu</th>
            <th>Total</th>
            <th>Status</th>
            <th>Ubah Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($reservasi as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold">{{ $item->kode_reservasi }}</div>
                <div class="small">{{ $item->user->name ?? '-' }}</div>
                <div class="small text-muted">{{ $item->user->email ?? '' }}</div>
              </td>
              <td>
                <div>{{ \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d M Y') }} ({{ $item->jam_reservasi }})</div>
                <div class="small text-muted">{{ $item->area_meja }} &bull; {{ $item->jumlah_orang }} org</div>
                @if ($item->catatan)
                  <div class="small fst-italic text-muted">Catatan: {{ $item->catatan }}</div>
                @endif
              </td>
              <td>
                <ul class="mb-0 ps-3 small">
                  @foreach ($item->detail as $det)
                    <li>{{ $det->menu->nama_menu ?? 'Menu dihapus' }} <strong>({{ $det->jumlah }}x)</strong></li>
                  @endforeach
                </ul>
              </td>
              <td class="fw-bold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
              <td>
                @if ($item->status === 'Menunggu Konfirmasi')
                  <span class="badge-table warning">{{ $item->status }}</span>
                @elseif ($item->status === 'Dikonfirmasi' || $item->status === 'Selesai')
                  <span class="badge-table success">{{ $item->status }}</span>
                @else
                  <span class="badge-table failed">{{ $item->status }}</span>
                @endif
              </td>
              <td>
                <form action="{{ route('admin.reservasi.status', $item) }}" method="POST" class="d-flex gap-1">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="form-select form-select-sm" style="min-width: 155px;">
                    @foreach (['Menunggu Konfirmasi', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
                      <option value="{{ $st }}" @selected($item->status === $st)>{{ $st }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">
                    Simpan
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">Belum ada transaksi reservasi masuk.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection