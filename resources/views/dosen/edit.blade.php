@extends('layouts.app')

@section('title', 'Ubah Dosen')
@section('breadcrumb', 'Akademik / Dosen / Ubah Data Dosen Tetap')

@section('content')
    <section class="card form-card-narrow">
        <h2 class="card-title-divider">Ubah Data Dosen &mdash; {{ $dosen->nidn }}</h2>

        <form method="POST" action="{{ route('dosen.update', $dosen) }}">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nidn" class="form-label">NIDN (Tepat 10 Digit)</label>
                    <input
                        type="text"
                        id="nidn"
                        name="nidn"
                        value="{{ old('nidn', $dosen->nidn) }}"
                        maxlength="10"
                        inputmode="numeric"
                        pattern="[0-9]{10}"
                        class="form-control @error('nidn') is-invalid @enderror"
                        required
                    >
                    <span class="form-hint">Pengecualian ID sendiri aktif via Rule::unique()-&gt;ignore().</span>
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
                        value="{{ old('prodi', $dosen->prodi) }}"
                        maxlength="80"
                        class="form-control @error('prodi') is-invalid @enderror"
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
                    value="{{ old('nama', $dosen->nama) }}"
                    maxlength="120"
                    class="form-control @error('nama') is-invalid @enderror"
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
                    required
                >{{ old('alamat', $dosen->alamat) }}</textarea>
                @error('alamat')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('dosen.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </section>
@endsection
