@extends('layout.admin')

@section('title', 'Tambah Menu')
@section('subtitle', 'Tambahkan menu baru ke katalog Cafe Cery')

@section('content')
<div class="table-card-custom p-4">
  <form action="{{ route('admin.data-menu.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.menu.form')
  </form>
</div>
@endsection
