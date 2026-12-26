@extends('layouts.app')

@section('title', 'Ubah Inventori')
@section('breadcrumb', 'Master Data / Inventori / Ubah Data Barang')

@section('content')
    <section class="card form-card-narrow">
        <h2 class="card-title-divider">Ubah Data Inventori &mdash; {{ $inventori->kode_barang }}</h2>

        <form method="POST" action="{{ route('inventori.update', $inventori) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode_barang" class="form-label">Kode Barang (Otomatis)</label>
                <div class="auto-code-wrap">
                    <input
                        type="text"
                        id="kode_barang"
                        value="{{ $inventori->kode_barang }}"
                        class="auto-code-input"
                        readonly
                    >
                    <span class="badge-auto">AUTO</span>
                </div>
                <span class="form-hint">Kode barang dikunci otomatis oleh server dan tidak dapat diubah manual.</span>
            </div>

            <div class="form-group">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    value="{{ old('nama_barang', $inventori->nama_barang) }}"
                    class="form-control @error('nama_barang') is-invalid @enderror"
                    required
                >
                @error('nama_barang')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori" class="form-label">Kategori</label>
                <input
                    type="text"
                    id="kategori"
                    name="kategori"
                    value="{{ old('kategori', $inventori->kategori) }}"
                    class="form-control @error('kategori') is-invalid @enderror"
                    required
                >
                @error('kategori')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="stok" class="form-label">Jumlah Stok</label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', $inventori->stok) }}"
                        min="0"
                        step="1"
                        class="form-control @error('stok') is-invalid @enderror"
                        required
                    >
                    @error('stok')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga" class="form-label">Harga Satuan (Rp)</label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga', $inventori->harga) }}"
                        min="0"
                        step="1"
                        class="form-control @error('harga') is-invalid @enderror"
                        required
                    >
                    @error('harga')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('inventori.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </section>
@endsection
