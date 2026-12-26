@extends('layouts.app')

@section('title', 'Dosen')
@section('breadcrumb', 'Akademik / Pengelolaan Data Dosen Tetap')

@section('content')
    <section class="card">
        <div class="card-header-flex">
            <div>
                <h2 class="card-header-title">Pengelolaan Data Dosen Tetap</h2>
                <p class="card-header-sub">Kelola NIDN 10 digit unik, nama lengkap, program studi, dan alamat tempat tinggal.</p>
            </div>
            <a href="{{ route('dosen.create') }}" class="btn btn-primary">+ Tambah Dosen</a>
        </div>

        @if (session('sukses'))
            <div class="alert-success">
                <span>&#10003;</span>
                <span>{{ session('sukses') }}</span>
            </div>
        @endif

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Program Studi</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dosens as $dsn)
                        <tr>
                            <td class="cell-nidn">{{ $dsn->nidn }}</td>
                            <td class="cell-bold">{{ $dsn->nama }}</td>
                            <td class="cell-muted">{{ $dsn->prodi }}</td>
                            <td class="cell-muted">{{ $dsn->alamat }}</td>
                            <td>
                                <div class="aksi-group">
                                    <a href="{{ route('dosen.edit', $dsn) }}" class="btn btn-edit">Ubah</a>
                                    <form method="POST" action="{{ route('dosen.destroy', $dsn) }}" data-confirm="Hapus data dosen {{ $dsn->nidn }} - {{ $dsn->nama }}?" onsubmit="return confirm(this.dataset.confirm);">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">Belum ada data dosen tetap tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer-note">
            <span>Total tercatat: {{ $dosens->count() }} dosen tetap &nbsp;|&nbsp; Proteksi AturanDosenRequest (digits:10 &amp; unique) aktif</span>
        </div>
    </section>
@endsection
