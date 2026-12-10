@extends('layout.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan operasional Cery Coffee')

@section('content')
<div class="row g-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Total Menu</div>
            <div class="stat-value">0</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Meja Indoor & Outdoor</div>
            <div class="stat-value">0</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Smoking Area</div>
            <div class="stat-value">0</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-stat">
            <div class="stat-label">Reservasi Hari Ini</div>
            <div class="stat-value">0</div>
        </div>
    </div>
</div>
@endsection