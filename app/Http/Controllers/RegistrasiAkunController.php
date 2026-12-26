<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrasiAkunRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistrasiAkunController extends Controller
{
    public function formSignUp(): View
    {
        return view('auth.signup');
    }

    /**
     * Simpan akun terenkripsi Bcrypt lalu jalankan auto-login dengan regenerasi sesi.
     */
    public function simpanSignUp(RegistrasiAkunRequest $request): RedirectResponse
    {
        $valid = $request->validated();

        $akun = User::create([
            'name' => $valid['name'],
            'username' => $valid['username'],
            'email' => $valid['email'],
            'password' => Hash::make($valid['password']),
        ]);

        Auth::login($akun);
        $request->session()->regenerate();

        return redirect()->route('main')
            ->with('sukses', 'Registrasi berhasil! Anda telah masuk otomatis ke SIM-PRAKTIKUM SI-6.');
    }
}
