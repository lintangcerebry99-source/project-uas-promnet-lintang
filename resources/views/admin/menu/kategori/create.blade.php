@extends('layout.admin')

@section('title', 'Tambah Menu')
@section('subtitle', 'Isi formulir berikut untuk menambah menu baru Cery Coffee')

@section('content')
  <div class="table-card-custom p-4 text-start">
    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      @include('admin.menu._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.menu.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection