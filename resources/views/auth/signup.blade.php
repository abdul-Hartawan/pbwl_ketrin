<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-Up — SIM-PRAKTIKUM SI-6 Laravel 13</title>
    <link rel="stylesheet" href="{{ asset('css/portal-praktikum.css') }}">
</head>
<body>
    <div class="signup-page">
        <div class="signup-card">
            <div class="signup-card-header">
                <h1>Registrasi Akun Baru &mdash; SIM-PRAKTIKUM SI-6</h1>
                <p>Validasi otomatis oleh RegistrasiAkunRequest diikuti aktivasi sesi Auto-Login.</p>
            </div>

            <div class="signup-card-body">
                @if ($errors->any())
                    <div class="alert-error-top">
                        <strong>Periksa kembali data pendaftaran Anda:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('signup.simpan') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-with-check">
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Cathryne"
                                required
                                autofocus
                            >
                            @if (old('name') && !$errors->has('name'))
                                <span class="input-check-mark">&#10003;</span>
                            @endif
                        </div>
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="username" class="form-label">Username (Unik)</label>
                            <div class="input-with-check">
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ old('username') }}"
                                    class="form-control @error('username') is-invalid @enderror"
                                    placeholder="cathryne_si6"
                                    required
                                >
                                @if (old('username') && !$errors->has('username'))
                                    <span class="input-check-mark">&#10003;</span>
                                @endif
                            </div>
                            @error('username')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Mahasiswa</label>
                            <div class="input-with-check">
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="cathryne@uinsu.ac.id"
                                    required
                                >
                                @if (old('email') && !$errors->has('email'))
                                    <span class="input-check-mark">&#10003;</span>
                                @endif
                            </div>
                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="password" class="form-label">Password (Minimal 8 Karakter)</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required
                            >
                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                required
                            >
                        </div>
                    </div>

                    <div class="alert-info">
                        &#10003; Auto-Login Aktif: Akun langsung diarahkan menuju /main setelah tersimpan ke MySQL.
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Daftar &amp; Masuk Otomatis</button>
                </form>

                <div class="auth-switch-link">
                    Sudah memiliki akun? <a href="{{ route('login') }}">Kembali ke Sign-In</a>
                </div>
            </div>
        </div>
    </div>

    <div class="watermark-badge">Cathryne | 0702241051</div>
</body>
</html>
