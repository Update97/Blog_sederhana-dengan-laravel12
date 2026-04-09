@extends('layout.app')

@section('content')
    <h2 class="content-title">Fortopolio Project</h2>
    
    <div class="portfolio-grid">
        <div class="card">
            <div class="card-img" style="background-image: url('{{ asset('23.png') }}');"></div>
            <div class="card-body">
                <span class="card-tag">Web App</span>
                <h3 class="card-title">System TickTrack by:Youtube</h3>
                <p class="card-text">Aplikasi sederhana ini adalah aplikasi Tracking tiket pengaduan keluhan pelanggan yang dimana datanya masih bersifat dummy</p>
                <a href="#" style="color: var(--accent-orange); font-weight: 600; text-decoration: none;">Baca Selengkapnya →</a>
            </div>
        </div>

        <div class="card">
            <div class="card-img" style="background-image: url('{{ asset('Elektronikku.png') }}');"></div>
            <div class="card-body">
                <span class="card-tag">Web App</span>
                <h3 class="card-title">Elektronikku by:Youtube</h3>
                <p class="card-text">Aplikasi sederhana ini adalah aplikasi untuk Pengelolaan inventory gudang Elektronik dengan laravel dimana didalamnya sudah termasuk Authentikasi sebagai standar aplikasi</p>
                <a href="#" style="color: var(--accent-orange); font-weight: 600; text-decoration: none;">Baca Selengkapnya →</a>
            </div>
        </div>
    </div>
@endsection