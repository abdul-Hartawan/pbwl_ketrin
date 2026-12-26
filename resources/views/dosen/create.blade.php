@extends('layouts.app')

@section('title', 'Tambah Dosen')
@section('breadcrumb', 'Akademik / Dosen / Tambah Data Dosen Tetap')

@section('content')
    <section class="card form-card-narrow">
        <h2 class="card-title-divider">Tambah Data Dosen Tetap</h2>

        <form method="POST" action="{{ route('dosen.store') }}">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nidn" class="form-label">NIDN (Tepat 10 Digit)</label>
                    <input
                        type="text"
                        id="nidn"
                        name="nidn"
                        value="{{ old('nidn') }}"
                        maxlength="10"
                        inputmode="numeric"
                        pattern="[0-9]{10}"
                        class="form-control @error('nidn') is-invalid @enderror"
                        placeholder="2015048899"
                        required
                        autofocus
                    >
                    <span class="form-hint">Harus tepat 10 karakter angka unik (validasi AturanDosenRequest).</span>
                    @error('nidn')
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
            </div>

            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap Dosen (Beserta Gelar)</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    maxlength="120"
                    class="form-control @error('nama') is-invalid @enderror"
                    placeholder="Contoh: Ardiansyah, M.Kom"
                    required
                >
                @error('nama')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat" class="form-label">Alamat Tempat Tinggal</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    maxlength="255"
                    class="form-control @error('alamat') is-invalid @enderror"
                    placeholder="Jl. Willem Iskandar Psr V, Medan"
                    required
                >{{ old('alamat') }}</textarea>
                @error('alamat')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Dosen</button>
                <a href="{{ route('dosen.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </section>
@endsection
