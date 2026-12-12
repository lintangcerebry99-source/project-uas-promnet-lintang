@extends('layout.admin')

@section('title', 'Edit Menu')
@section('subtitle', 'Perbarui data menu Cafe Cery')

@section('content')
<div class="table-card-custom p-4">
  <form action="{{ route('admin.data-menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.menu.form', ['menu' => $menu])
  </form>
</div>
@endsection
