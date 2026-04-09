@extends('layout.app')

@section('content')
    <div class="dashboard-wrapper">
        <div class="welcome-banner">
            <h1 style="font-size: 1.8rem;">Selamat Datang Kembali {{ Auth()->user()->name }} ! 🖐</h1>
            <p style="opacity: 0.8;">Hari ini adalah {{ date('l, d F Y H:i') }}.</p>
        </div>

        <div class="stats-grid">
            @if (Auth::user()->role == 'superadmin')
                {{-- Kartu ini hanya muncul di layar Admin --}}
                <div class="stat-card">Total Portofolio...</div>
                <div class="stat-card">Total Kunjungan...</div>
            @endif

            {{-- Kartu ini muncul di layar Admin DAN Pengunjung --}}
            <div class="stat-card">Artikel Blog: {{ $totalBlog }}</div>
        </div>

        <div class="dashboard-lower">
            <div class="activity-feed">
                <h3 style="margin-bottom: 1.5rem;">Aktivitas Terbaru</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 1rem 0; border-bottom: 1px solid #eee; display: flex; gap: 1rem;">
                        <div style="color: var(--accent-orange);"></div>
                        <div>
                            <p style="margin:0; font-weight: 600;">Deployment Berhasil</p>
                            <small style="color: gray;">Proyek 'E-Commerce' telah diperbarui 2 jam yang lalu.</small>
                        </div>
                    </li>
                    <li style="padding: 1rem 0; border-bottom: 1px solid #eee; display: flex; gap: 1rem;">
                        <div style="color: var(--accent-orange);"></div>
                        <div>
                            <p style="margin:0; font-weight: 600;">Komentar Baru</p>
                            <small style="color: gray;">Seseorang mengomentari artikel "Belajar Laravel".</small>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="activity-feed" style="background-color: var(--bg-light);">
                <h3 style="margin-bottom: 1rem;">Aksi Cepat</h3>
                <button
                    style="width: 100%; padding: 0.8rem; background: var(--primary-dark); color: white; border: none; border-radius: 8px; margin-bottom: 10px; cursor: pointer;">
                    + Tambah Proyek
                </button>
                <button type="button" onclick="window.location.href='{{ route('blog.create') }}'"
                    style="width: 100%; padding: 0.8rem; background: white; color: var(--primary-dark); border: 1px solid var(--primary-dark); border-radius: 8px; cursor: pointer;">
                    + Tulis Artikel
                </button>
            </div>
        </div>
    </div>
@endsection
