
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Daftar | FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="grid min-h-screen lg:grid-cols-2">

    <!-- PANEL BRANDING DESKTOP -->
    <section class="relative hidden min-h-screen overflow-hidden border-r border-white/10 bg-[#0D111C] lg:flex lg:flex-col lg:justify-between lg:p-10 xl:p-14">

        <div class="pointer-events-none absolute -right-32 top-20 h-96 w-96 rounded-full bg-red-600/10 blur-[100px]"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 h-96 w-96 rounded-full bg-yellow-500/10 blur-[100px]"></div>

        <a href="/" class="relative z-10 inline-block w-fit">
            <img src="{{ asset('images/fnaro-logo.png') }}"
                 alt="FNARO Logo"
                 class="h-12 w-auto object-contain xl:h-14">
        </a>

        <div class="relative z-10 max-w-xl py-12">
            <p class="mb-5 text-xs font-bold uppercase tracking-[0.35em] text-red-500 xl:text-sm">
                Join The Platform
            </p>

            <h1 class="text-5xl font-black leading-tight xl:text-6xl">
                YOUR
                <span class="text-red-500">PERFORMANCE.</span>
                YOUR STRATEGY.
            </h1>

            <p class="mt-7 max-w-md text-sm leading-8 text-gray-400 xl:text-base">
                Bergabunglah dengan FNARO dan mulai pahami
                pertandingan bela diri melalui analisis yang
                lebih terstruktur dan objektif.
            </p>

            <div class="mt-10 flex items-center gap-4">
                <div class="h-1 w-14 bg-red-600"></div>
                <span class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-500">
                    Analyze · Review · Improve
                </span>
            </div>
        </div>

        <p class="relative z-10 text-xs text-gray-600">
            © {{ date('Y') }} FNARO. All rights reserved.
        </p>
    </section>

    <!-- FORM REGISTER -->
    <main class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-8 sm:py-12 lg:px-10">

        <div class="w-full max-w-md min-w-0">

            <!-- LOGO MOBILE -->
            <div class="mb-8 lg:hidden">
                <a href="/" class="inline-block">
                    <img src="{{ asset('images/fnaro-logo.png') }}"
                         alt="FNARO Logo"
                         class="h-12 w-auto object-contain">
                </a>
            </div>

            <!-- JUDUL -->
            <div class="mb-7">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Create Your Account
                </p>

                <h2 class="text-3xl font-black tracking-tight sm:text-4xl">
                    Bergabung dengan FNARO
                </h2>

                <p class="mt-3 text-sm leading-6 text-gray-400">
                    Buat akun sebagai atlet atau pelatih untuk memulai.
                </p>
            </div>

            <!-- ERROR -->
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('register.process') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-gray-300">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-3.5 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-gray-300">
                        Username
                    </label>

                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                        placeholder="Buat username"
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-3.5 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-300">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-3.5 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <div>
                    <label for="role" class="mb-2 block text-sm font-semibold text-gray-300">
                        Daftar Sebagai
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-3.5 text-base text-white outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                        <option value="" class="bg-[#111827]">Pilih jenis akun</option>
                        <option value="atlet" @selected(old('role') === 'atlet') class="bg-[#111827]">Atlet</option>
                        <option value="pelatih" @selected(old('role') === 'pelatih') class="bg-[#111827]">Pelatih</option>
                    </select>
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-300">
                        Password
                    </label>

                    <div class="relative" data-password-wrapper>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] py-3.5 pl-4 pr-12 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                        >
                        @include('partials.password-toggle-button')
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-300">
                        Konfirmasi Password
                    </label>

                    <div class="relative" data-password-wrapper>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] py-3.5 pl-4 pr-12 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                        >
                        @include('partials.password-toggle-button')
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-600 py-4 text-sm font-bold tracking-wide text-white shadow-lg shadow-red-950/30 transition hover:bg-red-700 active:scale-[0.99]"
                >
                    BUAT AKUN FNARO
                </button>
            </form>

            <!-- LOGIN -->
            <p class="mt-7 text-center text-sm text-gray-400">
                Sudah memiliki akun?
                <a href="{{ route('login') }}"
                   class="font-semibold text-red-400 transition hover:text-red-300">
                    Masuk sekarang
                </a>
            </p>

            <p class="mt-8 text-center text-xs text-gray-600">
                © {{ date('Y') }} FNARO · Martial Arts Analysis Platform
            </p>

        </div>
    </main>

</div>
@include('partials.password-toggle-script')
</body>
</html>
