<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Lupa Password | FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-[#080B13] px-4 py-8 font-sans text-white sm:px-5 sm:py-12">

    <main class="w-full max-w-md min-w-0">

        <!-- LOGO -->
        <div class="mb-8 text-center sm:mb-10">
            <a href="{{ route('login') }}" class="inline-block">
                <img src="{{ asset('images/fnaro-logo.png') }}"
                     alt="FNARO Logo"
                     class="mx-auto h-12 w-auto object-contain sm:h-14">
            </a>
        </div>

        <!-- CARD -->
        <div class="rounded-2xl border border-white/10 bg-[#0D111C] p-5 shadow-2xl shadow-black/30 sm:p-9">

            <!-- ICON -->
            <div class="mb-7 flex justify-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-red-500/20 bg-red-500/10 sm:h-16 sm:w-16">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="30" height="30" viewBox="0 0 24 24"
                         fill="none" stroke="#E31B32"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                </div>
            </div>

            <!-- JUDUL -->
            <div class="text-center">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Account Recovery
                </p>

                <h1 class="text-2xl font-black sm:text-3xl">
                    Lupa Password?
                </h1>

                <p class="mt-4 text-sm leading-7 text-gray-400">
                    Jangan khawatir. Masukkan alamat email
                    yang terdaftar. Kami akan mengirimkan
                    tautan untuk mengatur ulang password Anda.
                </p>
            </div>

            <!-- SUCCESS -->
            @if (session('status'))
                <div class="mt-6 break-words rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm leading-6 text-green-300">
                    {{ session('status') }}
                </div>
            @endif

            <!-- ERROR -->
            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('password.email') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-300">
                        Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Masukkan email terdaftar"
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-4 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-600 py-4 text-sm font-bold tracking-wide text-white transition hover:bg-red-700 active:scale-[0.99]"
                >
                    KIRIM LINK RESET PASSWORD
                </button>
            </form>

            <!-- KEMBALI LOGIN -->
            <a href="{{ route('login') }}"
               class="mt-7 flex items-center justify-center gap-2 text-sm font-semibold text-gray-400 transition hover:text-white">
                <span aria-hidden="true">←</span>
                Kembali ke halaman login
            </a>

        </div>

        <p class="mt-8 text-center text-xs text-gray-600">
            © {{ date('Y') }} FNARO · Martial Arts Analysis Platform
        </p>

    </main>

</body>
</html>
