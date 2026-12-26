<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari_mhs', ''));
        $cariParam = $cari !== '' ? $cari : null;

        $mahasiswas = Mahasiswa::query()
            ->filterMahasiswa($cariParam)
            ->orderBy('nim', 'asc')
            ->paginate(10)
            ->withQueryString();

        $kelasUnik = $mahasiswas->getCollection()->pluck('kelas')->unique()->values();
        $labelKelas = $kelasUnik->count() === 1 ? ' kelas ' . $kelasUnik->first() : '';

        return view('mahasiswa.index', compact('mahasiswas', 'cari', 'labelKelas'));
    }

    public function create(): View
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $valid = $request->validate([
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:120'],
            'kelas' => ['required', 'string', 'max:20'],
            'prodi' => ['required', 'string', 'max:80'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nim.unique' => 'NIM tersebut sudah terdaftar.',
            'nama.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'nama.max' => 'Nama maksimal 120 karakter.',
            'kelas.required' => 'Kelas wajib diisi.',
            'kelas.max' => 'Kelas maksimal 20 karakter.',
            'prodi.required' => 'Program studi wajib diisi.',
            'prodi.max' => 'Program studi maksimal 80 karakter.',
        ]);

        Mahasiswa::create($valid);

        return redirect()->route('mahasiswa.index')
            ->with('sukses', 'Data mahasiswa baru berhasil disimpan.');
    }

    public function show(Mahasiswa $mahasiswa): RedirectResponse
    {
        return redirect()->route('mahasiswa.edit', $mahasiswa);
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $valid = $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)],
            'nama' => ['required', 'string', 'max:120'],
            'kelas' => ['required', 'string', 'max:20'],
            'prodi' => ['required', 'string', 'max:80'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nim.unique' => 'NIM tersebut sudah digunakan mahasiswa lain.',
            'nama.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'nama.max' => 'Nama maksimal 120 karakter.',
            'kelas.required' => 'Kelas wajib diisi.',
            'kelas.max' => 'Kelas maksimal 20 karakter.',
            'prodi.required' => 'Program studi wajib diisi.',
            'prodi.max' => 'Program studi maksimal 80 karakter.',
        ]);

        $mahasiswa->update($valid);

        return redirect()->route('mahasiswa.index')
            ->with('sukses', 'Perubahan data mahasiswa berhasil disimpan.');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('sukses', 'Data mahasiswa berhasil dihapus.');
    }
}
