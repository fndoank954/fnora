
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Reset Password | FNARO</title>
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

            <!-- JUDUL -->
            <div class="mb-7 text-center">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Account Security
                </p>

                <h1 class="text-2xl font-black sm:text-3xl">
                    Reset Password
                </h1>

                <p class="mt-3 text-sm leading-6 text-gray-400">
                    Buat password baru untuk mengamankan akun FNARO Anda.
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
            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-300">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        required
                        autocomplete="email"
                        placeholder="Email terdaftar"
                        class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-4 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-300">
                        Password Baru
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
                            class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] py-4 pl-4 pr-12 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                        >
                        @include('partials.password-toggle-button')
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-300">
                        Konfirmasi Password Baru
                    </label>

                    <div class="relative" data-password-wrapper>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] py-4 pl-4 pr-12 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                        >
                        @include('partials.password-toggle-button')
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-600 py-4 text-sm font-bold tracking-wide text-white transition hover:bg-red-700 active:scale-[0.99]"
                >
                    SIMPAN PASSWORD BARU
                </button>
            </form>

            <!-- KEMBALI LOGIN -->
            <a href="{{ route('login') }}"
               class="mt-7 block text-center text-sm font-semibold text-gray-400 transition hover:text-white">
                ← Kembali ke Login
            </a>

        </div>

        <p class="mt-8 text-center text-xs text-gray-600">
            © {{ date('Y') }} FNARO · Martial Arts Analysis Platform
        </p>

    </main>

@include('partials.password-toggle-script')
</body>
</html>
