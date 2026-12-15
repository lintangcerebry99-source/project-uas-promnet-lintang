@extends('layout.user')

@section('title', 'Beranda — Cery Coffee')

@section('content')
<section class="py-5 text-center">
  <div class="container py-5">
    <h1 class="display-5 fw-bold mb-3">Selamat Datang di Cery Coffee</h1>
    <p class="lead text-muted mb-4">
      Nikmati racikan Artisan Coffee, Signature Drinks, dan Homemade Dessert terbaik kami.
    </p>
    <a href="{{ route('user.katalog-menu') }}" class="btn btn-dark px-4 py-2">
      Lihat Katalog Menu
    </a>
  </div>
</section>
@endsection