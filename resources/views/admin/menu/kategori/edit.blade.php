@extends('layout.admin')

@section('title', 'Ubah Menu')
@section('subtitle', 'Perbarui data menu Cery Coffee yang dipilih')

@section('content')
  <div class="table-card-custom p-4 text-start">
    <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      @include('admin.menu._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.menu.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection