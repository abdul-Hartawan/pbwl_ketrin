<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Inventori;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthSessionController extends Controller
{
    public function formSignIn(): View
    {
        return view('auth.signin');
    }

    /**
     * Validasi username dan password serta regenerasi sesi aktif.
     */
    public function prosesSignIn(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 40 karakter.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($kredensial, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $username = Auth::user()->username;

            return redirect()->intended(route('main'))
                ->with('sukses', 'Sign-In berhasil! Sesi aktif akun ' . $username . ' telah diregenerasi oleh AuthSessionController.');
        }

        return back()->withErrors([
            'username' => 'Username atau password yang dimasukkan tidak sesuai.',
        ])->onlyInput('username');
    }

    /**
     * Menampilkan beranda utama dengan statistik dinamis dari database.
     */
    public function berandaMain(): View
    {
        $totalInventori = Inventori::count();
        $kodeTerakhir = Inventori::max('kode_barang');
        $kodeBerikutnya = Inventori::buatKodeInventori();
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();

        return view('utama.main', compact(
            'totalInventori',
            'kodeTerakhir',
            'kodeBerikutnya',
            'totalMahasiswa',
            'totalDosen'
        ));
    }

    /**
     * Membatalkan sesi aktif dan memperbarui token CSRF.
     */
    public function prosesSignOut(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Sesi Anda telah diakhiri dengan aman.');
    }
}
