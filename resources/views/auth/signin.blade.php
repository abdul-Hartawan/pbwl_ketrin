<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-In — SIM-PRAKTIKUM SI-6 Laravel 13</title>
    <link rel="stylesheet" href="{{ asset('css/portal-praktikum.css') }}">
</head>
<body>
    <div class="auth-page">
        <div class="auth-hero-banner">
            <h1>SIM-PRAKTIKUM SI-6 &bull; LARAVEL 13</h1>
            <p>Autentikasi Sesi Terproteksi &amp; Manajemen Data Akademik</p>
        </div>

        <div class="signin-card-wrap">
            <div class="signin-card">
                <div class="signin-left">
                    <h2>Sign-In Pengguna</h2>
                    <p class="signin-subtitle">Masukkan kredensial terdaftar untuk membuka sesi.</p>

                    @if (session('info'))
                        <div class="alert-info">&#10003; {{ session('info') }}</div>
                    @endif

                    <form method="POST" action="{{ route('signin.aksi') }}">
                        @csrf
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                class="form-control @error('username') is-invalid @enderror"
                                placeholder="cathryne_si6"
                                required
                                autofocus
                            >
                            @error('username')
                                <div class="alert-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password Anda"
                                required
                            >
                            @error('password')
                                <div class="alert-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <label class="checkbox-row">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Pertahankan sesi di perangkat ini</span>
                        </label>

                        <button type="submit" class="btn btn-primary btn-block">Masuk (Sign-In)</button>
                    </form>

                    <div class="auth-switch-link">
                        Belum punya akun? <a href="{{ route('signup') }}">Buat Akun Baru</a>
                    </div>
                </div>

                <div class="signin-right">
                    <span class="badge-teal-solid">Keamanan Sesi</span>
                    <h3>Proteksi Laravel 13</h3>

                    <div class="security-item">
                        <div class="security-title">&#10003; Enkripsi Bcrypt</div>
                        <div class="security-desc">Sandi dicocokkan via Auth::attempt()</div>
                    </div>

                    <div class="security-item">
                        <div class="security-title">&#10003; Proteksi CSRF</div>
                        <div class="security-desc">Token @@csrf aktif pada setiap formulir</div>
                    </div>

                    <div class="security-item">
                        <div class="security-title">&#10003; Regenerasi Sesi</div>
                        <div class="security-desc">Cegah session fixation pasca-login</div>
                    </div>

                    <div class="security-item">
                        <div class="security-title">&#10003; Sign-Out Bersih</div>
                        <div class="security-desc">invalidate() &amp; regenerateToken()</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="watermark-badge">Cathryne | 0702241051</div>
</body>
</html>
