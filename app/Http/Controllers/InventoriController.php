<?php

namespace App\Http\Controllers;

use App\Models\Inventori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoriController extends Controller
{
    public function index(): View
    {
        $inventoris = Inventori::orderBy('kode_barang', 'asc')->get();
        $kodeOtomatis = Inventori::buatKodeInventori();

        return view('inventori.index', compact('inventoris', 'kodeOtomatis'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('inventori.index');
    }

    /**
     * Simpan data barang baru memakai kode otomatis yang dibangkitkan ulang di sisi server.
     */
    public function store(Request $request): RedirectResponse
    {
        $valid = $request->validate([
            'nama_barang' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:80'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'integer', 'min:0'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 120 karakter.',
            'kategori.required' => 'Kategori barang wajib diisi.',
            'kategori.max' => 'Kategori maksimal 80 karakter.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stok.min' => 'Jumlah stok tidak boleh bernilai negatif.',
            'harga.required' => 'Harga satuan wajib diisi.',
            'harga.integer' => 'Harga satuan harus berupa angka bulat tanpa titik atau koma.',
            'harga.min' => 'Harga satuan tidak boleh bernilai negatif.',
        ]);

        $inventori = DB::transaction(function () use ($valid): Inventori {
            $valid['kode_barang'] = Inventori::buatKodeInventori();

            return Inventori::create($valid);
        });

        return redirect()->route('inventori.index')
            ->with('sukses', 'Barang berhasil disimpan dengan kode ' . $inventori->kode_barang . '.');
    }

    public function show(Inventori $inventori): RedirectResponse
    {
        return redirect()->route('inventori.edit', $inventori);
    }

    public function edit(Inventori $inventori): View
    {
        return view('inventori.edit', compact('inventori'));
    }

    public function update(Request $request, Inventori $inventori): RedirectResponse
    {
        $valid = $request->validate([
            'nama_barang' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:80'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'integer', 'min:0'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 120 karakter.',
            'kategori.required' => 'Kategori barang wajib diisi.',
            'kategori.max' => 'Kategori maksimal 80 karakter.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stok.min' => 'Jumlah stok tidak boleh bernilai negatif.',
            'harga.required' => 'Harga satuan wajib diisi.',
            'harga.integer' => 'Harga satuan harus berupa angka bulat tanpa titik atau koma.',
            'harga.min' => 'Harga satuan tidak boleh bernilai negatif.',
        ]);

        $inventori->update($valid);

        return redirect()->route('inventori.index')
            ->with('sukses', 'Data inventori ' . $inventori->kode_barang . ' berhasil diperbarui.');
    }

    public function destroy(Inventori $inventori): RedirectResponse
    {
        $kode = $inventori->kode_barang;
        $inventori->delete();

        return redirect()->route('inventori.index')
            ->with('sukses', 'Data inventori ' . $kode . ' berhasil dihapus.');
    }
}
