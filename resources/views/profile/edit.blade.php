<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil {{ $user->role === 'pelatih' ? 'Coach' : 'Atlet' }} - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #18202d;
            max-width: 100%;
            overflow-x: hidden;
        }
        .main { margin-left: 250px; padding: 32px 38px; min-width: 0; }
        .page-label { color: #818b9a; font-size: 13px; margin-bottom: 7px; }
        .page-title { font-size: 27px; font-weight: 800; margin: 0; }
        .page-description { color: #778293; font-size: 13px; line-height: 1.7; margin-top: 8px; }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 22px;
        }
        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
        }
        .card h2 { margin: 0 0 4px; font-size: 16px; }
        .card-sub { color: #7b8796; font-size: 12px; margin: 0 0 18px; }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f3f6;
            font-size: 13px;
        }
        .info-row:last-child { border-bottom: none; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #334155; }
        .input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 13px;
        }
        .btn-dark {
            border: none;
            border-radius: 8px;
            background: #101827;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 18px;
            cursor: pointer;
        }
        .btn-dark:hover { background: #1e293b; }
        .btn-red {
            border: none;
            border-radius: 8px;
            background: #e43a46;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 18px;
            cursor: pointer;
        }
        .btn-red:hover { background: #c92f3b; }
        .alert-success {
            background: #e8f7ed;
            border: 1px solid #b7e4c7;
            color: #176b37;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-top: 18px;
        }
        .err { color: #c62828; font-size: 12px; margin-top: 5px; }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
            .grid-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
            .info-row { flex-direction: column; gap: 4px; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="page-label">AKUN</div>
        <h1 class="page-title">Profil {{ $user->role === 'pelatih' ? 'Coach' : 'Atlet' }}</h1>
        <p class="page-description">Kelola informasi akun, identitas pengguna, dan keamanan kata sandi Anda.</p>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if (session('success_password'))
            <div class="alert-success">{{ session('success_password') }}</div>
        @endif

        <section class="card" style="margin-top:22px;">
            <h2>Ringkasan Akun</h2>
            <p class="card-sub">Identitas akun Anda di sistem FNARO.</p>

            <div class="info-row">
                <span style="color:#7b8796;">ID Anggota</span>
                <strong style="font-family:monospace;">{{ $user->code }}</strong>
            </div>
            <div class="info-row">
                <span style="color:#7b8796;">Peran</span>
                <strong>{{ $user->role === 'pelatih' ? 'Coach / Pelatih' : 'Atlet' }}</strong>
            </div>
            <div class="info-row">
                <span style="color:#7b8796;">Status Akun</span>
                <strong style="color:{{ $user->is_active ? '#16a34a' : '#dc2626' }};">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </strong>
            </div>
            <div class="info-row">
                <span style="color:#7b8796;">{{ $user->role === 'pelatih' ? 'Atlet Binaan Aktif' : 'Coach Pembina Aktif' }}</span>
                <strong>{{ $activePartners }}</strong>
            </div>
            @if ($user->role === 'atlet')
                <div class="info-row">
                    <span style="color:#7b8796;">Total Video Dianalisis</span>
                    <strong>{{ $totalAnalyses }}</strong>
                </div>
            @endif
            <div class="info-row">
                <span style="color:#7b8796;">Bergabung Sejak</span>
                <strong>{{ $user->created_at?->format('d M Y') }}</strong>
            </div>
        </section>

        <div class="grid-2">
            <section class="card">
                <h2>Edit Informasi Profil</h2>
                <p class="card-sub">Perbarui nama lengkap, username, dan alamat email Anda.</p>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input" required>
                        @error('name') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="input" required>
                        @error('username') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required>
                        @error('email') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Tampilan Aplikasi (Gelap / Cerah)</label>
                        <select name="theme" class="input" onchange="toggleAppTheme(this.value)">
                            <option value="light" {{ old('theme', $user->theme ?: 'light') === 'light' ? 'selected' : '' }}>☀️ Cerah (Terang)</option>
                            <option value="dark" {{ old('theme', $user->theme ?: 'light') === 'dark' ? 'selected' : '' }}>🌙 Gelap (Hitam)</option>
                        </select>
                        @error('theme') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn-dark">Simpan Perubahan</button>
                </form>
            </section>

            <section class="card">
                <h2>Ubah Password</h2>
                <p class="card-sub">Pastikan menggunakan kata sandi minimal 8 karakter.</p>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" class="input" required>
                        @error('current_password') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="input" required>
                        @error('password') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="input" required>
                    </div>

                    <button type="submit" class="btn-red">Perbarui Password</button>
                </form>
            </section>
        </div>

        <section class="card" style="margin-top:20px;">
            <h2>Sesi &amp; Akun</h2>
            <p class="card-sub">Keluar dari sesi Anda saat ini.</p>

            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar dari akun?')">
                    @csrf
                    <button type="submit" class="btn-red">
                        ↪ &nbsp; Log Out
                    </button>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>
