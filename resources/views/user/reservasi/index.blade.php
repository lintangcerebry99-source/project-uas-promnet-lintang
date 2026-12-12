@extends('layout.user')

@section('title', 'Reservasi Saya — Cafe Cery')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 fw-bold text-cery-brown mb-0">Reservasi Saya</h1>
      <a href="{{ route('user.reservasi.create') }}" class="btn btn-dark">Buat Reservasi</a>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($reservasi->isEmpty())
      <div class="alert alert-light border">Belum ada reservasi.</div>
    @else
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Tanggal</th><th>Waktu</th><th>Jumlah</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            @foreach ($reservasi as $item)
              <tr>
                <td>{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                <td>{{ $item->waktu }}</td>
                <td>{{ $item->jumlah_orang }} orang</td>
                <td>{{ $item->lokasi_meja }}</td>
                <td><span class="badge bg-secondary">{{ ucfirst($item->status) }}</span></td>
                <td>
                  <form action="{{ route('user.reservasi.destroy', $item) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</section>
@endsection
