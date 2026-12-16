@extends('layout.admin')

@section('title', 'Tambah Kategori')
@section('subtitle', 'Isi formulir berikut untuk menambah kategori menu')

@section('content')
  <div class="table-card-custom p-4 text-start">
    <form action="{{ route('admin.kategori.store') }}" method="POST">
      @csrf

      @include('admin.menu.kategori._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.kategori.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection