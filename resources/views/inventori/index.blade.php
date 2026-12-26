@extends('layouts.app')

@section('title', 'Inventori')
@section('breadcrumb', 'Master Data / Pengelolaan Barang Kode Otomatis')

@section('content')
    @if (session('sukses'))
        <div class="alert-success">
            <span>&#10003;</span>
            <span>{{ session('sukses') }}</span>
        </div>
    @endif

    <div class="inventori-grid">
        <section class="card">
            <h2 class="card-title-divider">Input Barang Baru</h2>

            <form method="POST" action="{{ route('inventori.store') }}">
                @csrf

                <div class="form-group">
                    <label for="kode_barang" class="form-label">Kode Barang (Otomatis)</label>
                    <div class="auto-code-wrap">
                        <input
                            type="text"
                            id="kode_barang"
                            value="{{ $kodeOtomatis }}"
                            class="auto-code-input"
                            readonly
                        >
                        <span class="badge-auto">AUTO</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input
                        type="text"
                        id="nama_barang"
                        name="nama_barang"
                        value="{{ old('nama_barang') }}"
                        class="form-control @error('nama_barang') is-invalid @enderror"
                        placeholder="Headset Studio Sony MDR-7506"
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
                        value="{{ old('kategori') }}"
                        class="form-control @error('kategori') is-invalid @enderror"
                        placeholder="Audio Praktikum"
                        required
                    >
                    @error('kategori')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stok" class="form-label">Jumlah Stok</label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok') }}"
                        min="0"
                        step="1"
                        class="form-control @error('stok') is-invalid @enderror"
                        placeholder="9"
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
                        value="{{ old('harga') }}"
                        min="0"
                        step="1"
                        class="form-control @error('harga') is-invalid @enderror"
                        placeholder="1650000"
                        required
                    >
                    @error('harga')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Inventori</button>
            </form>
        </section>

        <section class="card">
            <div class="card-header-flex">
                <h2 class="card-header-title">Daftar Inventori Barang</h2>
                <span class="badge-next-code">&#10003; Kode berikut: {{ $kodeOtomatis }}</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th style="text-align: center;">Stok</th>
                            <th>Harga (Rp)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inventoris as $item)
                            <tr>
                                <td class="cell-code">{{ $item->kode_barang }}</td>
                                <td title="Kategori: {{ $item->kategori }}">{{ $item->nama_barang }}</td>
                                <td class="cell-num">{{ $item->stok }}</td>
                                <td style="white-space: nowrap;">{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    <div class="aksi-group">
                                        <a href="{{ route('inventori.edit', $item) }}" class="btn btn-edit">Ubah</a>
                                        <form method="POST" action="{{ route('inventori.destroy', $item) }}" data-confirm="Hapus barang {{ $item->kode_barang }} - {{ $item->nama_barang }}?" onsubmit="return confirm(this.dataset.confirm);">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">Belum ada data inventori barang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer-note">
                <span>Total tercatat: {{ $inventoris->count() }} barang aktif &nbsp;|&nbsp; Format kode otomatis server: KDB-XXXX</span>
            </div>
        </section>
    </div>
@endsection
