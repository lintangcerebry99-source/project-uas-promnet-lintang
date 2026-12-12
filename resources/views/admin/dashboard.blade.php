@extends('layout.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan operasional Cery Coffee')

@section('content')
<div class="row g-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Total Menu</div>
            <div class="stat-value">{{ $totalMenu }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Kategori Menu</div>
            <div class="stat-value">{{ $totalKategori }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Menu Tersedia</div>
            <div class="stat-value">{{ $menuTersedia }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Reservasi Hari Ini</div>
            <div class="stat-value">{{ $reservasiHariIni }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Reservasi Pending</div>
            <div class="stat-value">{{ $reservasiPending }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Menu Habis</div>
            <div class="stat-value">{{ $menuHabis }}</div>
        </div>
    </div>
</div>
@endsection