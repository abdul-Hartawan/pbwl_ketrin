@extends('layouts.app')

@section('title', 'Mahasiswa')
@section('breadcrumb', 'Akademik / Manajemen & Pencarian Data Mahasiswa')

@section('content')
    <section class="card">
        <div class="card-header-flex">
            <div>
                <h2 class="card-header-title">Manajemen &amp; Pencarian Mahasiswa</h2>
                <p class="card-header-sub">Saring data mahasiswa lintas NIM, nama, kelas, dan prodi dengan scopeFilterMahasiswa().</p>
            </div>
        </div>

        @if (session('sukses'))
            <div class="alert-success">
                <span>&#10003;</span>
                <span>{{ session('sukses') }}</span>
            </div>
        @endif

        <div class="toolbar-row">
            <form method="GET" action="{{ route('mahasiswa.index') }}" class="search-form">
                <div class="search-input-wrap">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="cari_mhs"
                        value="{{ $cari }}"
                        class="search-input"
                        placeholder="Cari NIM, Nama, Kelas, atau Prodi..."
                    >
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Cari</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-soft">Reset</a>
            </form>

            <a href="{{ route('mahasiswa.create') }}" class="btn btn-teal">+ Tambah Mahasiswa</a>
        </div>

        @if (filled($cari))
            <div class="filter-banner">
                Filter aktif untuk kata kunci &ldquo;{{ $cari }}&rdquo; &mdash; Ditemukan {{ $mahasiswas->total() }} rekaman mahasiswa{{ $labelKelas }}.
            </div>
        @endif

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Kelas</th>
                        <th>Program Studi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswas as $index => $mhs)
                        <tr>
                            <td>{{ $mahasiswas->firstItem() + $index }}</td>
                            <td class="cell-code">{{ $mhs->nim }}</td>
                            <td class="{{ $mhs->nim === '0702241051' ? 'cell-bold' : '' }}">{{ $mhs->nama }}</td>
                            <td><span class="pill-kelas">{{ $mhs->kelas }}</span></td>
                            <td class="cell-muted">{{ $mhs->prodi }}</td>
                            <td>
                                <div class="aksi-group">
                                    <a href="{{ route('mahasiswa.edit', $mhs) }}" class="btn btn-edit">Ubah</a>
                                    <form method="POST" action="{{ route('mahasiswa.destroy', $mhs) }}" data-confirm="Hapus data mahasiswa {{ $mhs->nim }} - {{ $mhs->nama }}?" onsubmit="return confirm(this.dataset.confirm);">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">
                                @if (filled($cari))
                                    Tidak ditemukan data mahasiswa untuk kata kunci &ldquo;{{ $cari }}&rdquo;.
                                @else
                                    Belum ada data mahasiswa tercatat.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer-note">
            <span>
                Halaman {{ $mahasiswas->currentPage() }} dari {{ max(1, $mahasiswas->lastPage()) }} ({{ $mahasiswas->total() }} rekaman cocok)@if (filled($cari)) &mdash; Parameter ?cari_mhs={{ $cari }} dipertahankan oleh withQueryString()@endif
            </span>
            {{ $mahasiswas->links('vendor.pagination.portal') }}
        </div>
    </section>
@endsection
