<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin | FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="min-h-screen lg:flex">
    @include('admin.partials.sidebar')

    <main class="min-w-0 flex-1 px-4 py-6 sm:px-7 lg:ml-64 lg:px-10 lg:py-10">
        <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">Akun</p>
                <h1 class="mt-2 text-2xl font-black sm:text-3xl">Profil Admin</h1>
                <p class="mt-2 text-sm text-gray-500">Kelola identitas akun administrator, keamanan kata sandi, dan tampilan tema gelap/cerah.</p>
            </div>

            <button type="button" onclick="toggleAppTheme()"
                class="flex items-center gap-2 rounded-xl border border-white/10 bg-[#0D111C] px-4 py-2.5 text-sm font-semibold transition hover:border-red-500/40">
                <span data-theme-icon>{{ ($user->theme ?: 'light') === 'dark' ? '🌙' : '☀️' }}</span>
                <span data-theme-label>{{ ($user->theme ?: 'light') === 'dark' ? 'Mode Gelap' : 'Mode Cerah' }}</span>
            </button>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                {{ session('success') }}
            </div>
        @endif
        @if (session('success_password'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                {{ session('success_password') }}
            </div>
        @endif

        <section class="mb-6 rounded-2xl border border-white/10 bg-[#0D111C] p-6">
            <h2 class="text-base font-bold">Ringkasan Akun Administrator</h2>
            <p class="mt-1 text-xs text-gray-500">Informasi utama akun admin FNARO.</p>

            <div class="mt-4 divide-y divide-white/10 text-sm">
                <div class="flex items-center justify-between py-3">
                    <span class="text-gray-400">ID Anggota</span>
                    <span class="font-mono font-bold">{{ $user->code }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-gray-400">Peran</span>
                    <span class="font-semibold">Administrator</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-gray-400">Total Atlet Terdaftar</span>
                    <span class="font-semibold">{{ number_format($totalAtlet) }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-gray-400">Total Coach Terdaftar</span>
                    <span class="font-semibold">{{ number_format($totalPelatih) }}</span>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-[#0D111C] p-6">
                <h2 class="text-base font-bold">Edit Profil &amp; Tampilan</h2>
                <p class="mt-1 text-xs text-gray-500">Simpan perubahan nama, username, email, dan preferensi tema tampilan.</p>

                <form action="{{ route('admin.profile.update') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                        @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                        @error('username') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                        @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Tampilan Tema</label>
                        <select name="theme" onchange="toggleAppTheme(this.value)"
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                            <option value="light" {{ old('theme', $user->theme ?: 'light') === 'light' ? 'selected' : '' }}>☀️ Cerah (Putih / Terang)</option>
                            <option value="dark" {{ old('theme', $user->theme ?: 'light') === 'dark' ? 'selected' : '' }}>🌙 Gelap (Hitam)</option>
                        </select>
                        @error('theme') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                        class="btn-keep-white rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                        Simpan Perubahan
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-white/10 bg-[#0D111C] p-6">
                <h2 class="text-base font-bold">Ubah Password</h2>
                <p class="mt-1 text-xs text-gray-500">Gunakan kata sandi minimal 8 karakter untuk keamanan akun Admin.</p>

                <form action="{{ route('admin.profile.password') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Password Saat Ini</label>
                        <input type="password" name="current_password" required
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                        @error('current_password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Password Baru</label>
                        <input type="password" name="password" required
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                        @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-gray-400">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white outline-none focus:border-red-500">
                    </div>

                    <button type="submit"
                        class="btn-keep-white rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                        Perbarui Password
                    </button>
                </form>
            </section>
        </div>
    </main>
</div>

</body>
</html>
