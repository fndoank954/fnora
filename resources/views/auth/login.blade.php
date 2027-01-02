
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Login | FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="grid min-h-screen lg:grid-cols-2">

    <!-- PANEL BRANDING DESKTOP -->
    <section class="relative hidden min-h-screen overflow-hidden border-r border-white/10 bg-[#0D111C] lg:flex lg:flex-col lg:justify-between lg:p-10 xl:p-14">

        <div class="pointer-events-none absolute -left-40 top-32 h-96 w-96 rounded-full bg-red-600/10 blur-[100px]"></div>
        <div class="pointer-events-none absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-yellow-500/10 blur-[100px]"></div>

        <a href="/" class="relative z-10 inline-block w-fit">
            <img src="{{ asset('images/fnaro-logo.png') }}"
                 alt="FNARO Logo"
                 class="h-12 w-auto object-contain xl:h-14">
        </a>

        <div class="relative z-10 max-w-xl py-12">
            <p class="mb-5 text-xs font-bold uppercase tracking-[0.35em] text-red-500 xl:text-sm">
                Martial Arts Intelligence
            </p>

            <h1 class="text-5xl font-black leading-tight xl:text-6xl">
                SEE THE FIGHT.
                <span class="text-red-500">UNDERSTAND</span>
                THE STRATEGY.
            </h1>

            <p class="mt-7 max-w-md text-sm leading-8 text-gray-400 xl:text-base">
                Analisis pertandingan bela diri dengan pendekatan
                teknologi untuk memahami performa, strategi,
                dan potensi perkembangan atlet.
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

    <!-- FORM LOGIN -->
    <main class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-8 sm:py-12 lg:px-10">

        <div class="w-full max-w-md min-w-0">

            <!-- LOGO MOBILE -->
            <div class="mb-9 lg:hidden">
                <a href="/" class="inline-block">
                    <img src="{{ asset('images/fnaro-logo.png') }}"
                         alt="FNARO Logo"
                         class="h-12 w-auto object-contain">
                </a>
            </div>

            <!-- JUDUL -->
            <div class="mb-8">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Welcome Back
                </p>

                <h2 class="text-3xl font-black tracking-tight sm:text-4xl">
                    Masuk ke Akun
                </h2>

                <p class="mt-3 text-sm leading-6 text-gray-400">
                    Masuk dan lanjutkan perjalanan analisis pertandingan Anda.
                </p>
            </div>

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('status'))
                <div class="mb-5 rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-300">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="login" class="mb-2 block text-sm font-semibold text-gray-300">
                        Email atau Username
                    </label>

                    <input
                        id="login"
                        type="text"
                        name="login"
                        value="{{ old('login') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan email atau username"
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-4 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="password" class="text-sm font-semibold text-gray-300">
                            Password
                        </label>

                        <a href="{{ route('password.request') }}"
                           class="shrink-0 text-xs font-semibold text-red-400 transition hover:text-red-300">
                            Lupa Password?
                        </a>
                    </div>

                    <div class="relative" data-password-wrapper>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] py-4 pl-4 pr-12 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                        >
                        @include('partials.password-toggle-button')
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-3 text-sm text-gray-400">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-white/20 accent-red-600"
                    >
                    Ingat saya
                </label>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-600 py-4 text-sm font-bold tracking-wide text-white shadow-lg shadow-red-950/30 transition hover:bg-red-700 active:scale-[0.99]"
                >
                    MASUK KE FNARO
                </button>
            </form>

            <!-- REGISTER -->
            <div class="my-8 flex items-center gap-4">
                <div class="h-px flex-1 bg-white/10"></div>
                <span class="text-center text-[10px] font-semibold tracking-wider text-gray-600 sm:text-xs">
                    BELUM MEMILIKI AKUN?
                </span>
                <div class="h-px flex-1 bg-white/10"></div>
            </div>

            <a href="{{ route('register') }}"
               class="block w-full rounded-xl border border-white/15 py-4 text-center text-sm font-bold text-white transition hover:border-red-500 hover:bg-red-500/5">
                Buat Akun Baru
            </a>

            <p class="mt-9 text-center text-xs text-gray-600">
                © {{ date('Y') }} FNARO · Martial Arts Analysis Platform
            </p>

        </div>
    </main>

</div>
@include('partials.password-toggle-script')
</body>
</html>
