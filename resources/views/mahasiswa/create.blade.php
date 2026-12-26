@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('breadcrumb', 'Akademik / Mahasiswa / Tambah Data Baru')

@section('content')
    <section class="card form-card-narrow">
        <h2 class="card-title-divider">Tambah Data Mahasiswa Baru</h2>

        <form method="POST" action="{{ route('mahasiswa.store') }}">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nim" class="form-label">NIM</label>
                    <input
                        type="text"
                        id="nim"
                        name="nim"
                        value="{{ old('nim') }}"
                        maxlength="20"
                        class="form-control @error('nim') is-invalid @enderror"
                        placeholder="0702241099"
                        required
                        autofocus
                    >
                    @error('nim')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kelas" class="form-label">Kelas</label>
                    <input
                        type="text"
                        id="kelas"
                        name="kelas"
                        value="{{ old('kelas', 'SI-6') }}"
                        maxlength="20"
                        class="form-control @error('kelas') is-invalid @enderror"
                        placeholder="SI-6"
                        required
                    >
                    @error('kelas')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap Mahasiswa</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    maxlength="120"
                    class="form-control @error('nama') is-invalid @enderror"
                    placeholder="Nama lengkap mahasiswa"
                    required
                >
                @error('nama')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="prodi" class="form-label">Program Studi</label>
                <input
                    type="text"
                    id="prodi"
                    name="prodi"
                    value="{{ old('prodi', 'Sistem Informasi') }}"
                    maxlength="80"
                    class="form-control @error('prodi') is-invalid @enderror"
                    placeholder="Sistem Informasi"
                    required
                >
                @error('prodi')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-teal">Simpan Mahasiswa</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </section>
@endsection
