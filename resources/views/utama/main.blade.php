@extends('layouts.app')

@section('title', 'Beranda')
@section('breadcrumb', 'Beranda / Ringkasan Sesi Terautentikasi')

@section('content')
    @if (session('sukses'))
        <div class="alert-success">
            <span>&#10003;</span>
            <span>{{ session('sukses') }}</span>
        </div>
    @endif

    <section class="card welcome-card">
        <div class="avatar-square-lg">{{ auth()->user()->inisial_profil }}</div>
        <div>
            <h1 class="welcome-title">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="welcome-meta">
                @if (auth()->user()->username === 'cathryne_si6')
                    NIM: 0702241051 &nbsp;|&nbsp; Kelas: Semester V / SI-6 &nbsp;|&nbsp; Guard: web (Driver: {{ config('session.driver') }})
                @else
                    Username: {{ auth()->user()->username }} &nbsp;|&nbsp; Email: {{ auth()->user()->email }} &nbsp;|&nbsp; Guard: web (Driver: {{ config('session.driver') }})
                @endif
            </p>
            <span class="pill-purple">Proteksi Middleware auth: Aktif</span>
        </div>
    </section>

    <section class="stat-grid">
        <a href="{{ route('inventori.index') }}" class="stat-card">
            <span class="stat-pill stat-pill-purple">Inventori Barang</span>
            <div class="stat-value">{{ $totalInventori }} Item</div>
            <div class="stat-caption">Kode Otomatis: {{ $kodeTerakhir ?? 'Belum ada' }}</div>
        </a>

        <a href="{{ route('mahasiswa.index') }}" class="stat-card">
            <span class="stat-pill stat-pill-teal">Mahasiswa SI-6</span>
            <div class="stat-value">{{ $totalMahasiswa }} Orang</div>
            <div class="stat-caption">Pencarian Multi-Kolom</div>
        </a>

        <a href="{{ route('dosen.index') }}" class="stat-card">
            <span class="stat-pill stat-pill-fuchsia">Dosen Tetap SI</span>
            <div class="stat-value">{{ $totalDosen }} Orang</div>
            <div class="stat-caption">Validasi NIDN 10 Digit</div>
        </a>
    </section>

    <section class="card info-card">
        <h3>Informasi Siklus Sesi &amp; Sign-Out</h3>
        <p>
            Seluruh halaman master data dilindungi middleware auth. Tekan tombol Sign-Out di sudut kiri bawah untuk memanggil
            Auth::logout(), $request-&gt;session()-&gt;invalidate(), dan $request-&gt;session()-&gt;regenerateToken() secara aman.
        </p>
    </section>
@endsection
