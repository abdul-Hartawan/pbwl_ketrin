@extends('layouts.app')

@section('title', 'Ubah Mahasiswa')
@section('breadcrumb', 'Akademik / Mahasiswa / Ubah Data')

@section('content')
    <section class="card form-card-narrow">
        <h2 class="card-title-divider">Ubah Data Mahasiswa &mdash; {{ $mahasiswa->nim }}</h2>

        <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nim" class="form-label">NIM</label>
                    <input
                        type="text"
                        id="nim"
                        name="nim"
                        value="{{ old('nim', $mahasiswa->nim) }}"
                        maxlength="20"
                        class="form-control @error('nim') is-invalid @enderror"
                        required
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
                        value="{{ old('kelas', $mahasiswa->kelas) }}"
                        maxlength="20"
                        class="form-control @error('kelas') is-invalid @enderror"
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
                    value="{{ old('nama', $mahasiswa->nama) }}"
                    maxlength="120"
                    class="form-control @error('nama') is-invalid @enderror"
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
                    value="{{ old('prodi', $mahasiswa->prodi) }}"
                    maxlength="80"
                    class="form-control @error('prodi') is-invalid @enderror"
                    required
                >
                @error('prodi')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </section>
@endsection
