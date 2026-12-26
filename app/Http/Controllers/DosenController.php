<?php

namespace App\Http\Controllers;

use App\Http\Requests\AturanDosenRequest;
use App\Models\Dosen;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DosenController extends Controller
{
    public function index(): View
    {
        $dosens = Dosen::orderBy('nama', 'asc')->get();

        return view('dosen.index', compact('dosens'));
    }

    public function create(): View
    {
        return view('dosen.create');
    }

    public function store(AturanDosenRequest $request): RedirectResponse
    {
        Dosen::create($request->validated());

        return redirect()->route('dosen.index')
            ->with('sukses', 'Data dosen baru berhasil disimpan ke MySQL.');
    }

    public function show(Dosen $dosen): RedirectResponse
    {
        return redirect()->route('dosen.edit', $dosen);
    }

    public function edit(Dosen $dosen): View
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(AturanDosenRequest $request, Dosen $dosen): RedirectResponse
    {
        $dosen->update($request->validated());

        return redirect()->route('dosen.index')
            ->with('sukses', 'Data dosen lolos validasi AturanDosenRequest dan berhasil diperbarui di MySQL.');
    }

    public function destroy(Dosen $dosen): RedirectResponse
    {
        $dosen->delete();

        return redirect()->route('dosen.index')
            ->with('sukses', 'Data dosen berhasil dihapus.');
    }
}
