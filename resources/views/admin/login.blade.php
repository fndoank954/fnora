
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Admin Login | FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-[#080B13] px-4 py-8 font-sans text-white sm:px-6">

    <main class="w-full max-w-md">

        <div class="mb-8 text-center">
            <img src="{{ asset('images/fnaro-logo.png') }}"
                 alt="FNARO Logo"
                 class="mx-auto h-14 w-auto object-contain">
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#0D111C] p-6 shadow-2xl shadow-black/30 sm:p-9">

            <div class="mb-8 text-center">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl border border-red-500/20 bg-red-500/10">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="30" height="30" viewBox="0 0 24 24"
                         fill="none" stroke="#E31B32"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Restricted Access
                </p>

                <h1 class="text-3xl font-black">
                    Admin Login
                </h1>

                <p class="mt-3 text-sm leading-6 text-gray-400">
                    Masuk ke pusat pengelolaan platform FNARO.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="login" class="mb-2 block text-sm font-semibold text-gray-300">
                        Email atau Username Admin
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
                        class="w-full rounded-xl border border-white/10 bg-[#111827] px-4 py-4 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-300">
                        Password Admin
                    </label>

                    <div class="relative" data-password-wrapper>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password Admin"
                            class="w-full rounded-xl border border-white/10 bg-[#111827] py-4 pl-4 pr-12 text-base text-white outline-none transition placeholder:text-gray-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 sm:text-sm"
                        >
                        @include('partials.password-toggle-button')
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-3 text-sm text-gray-400">
                    <input type="checkbox" name="remember" value="1"
                           class="h-4 w-4 accent-red-600">
                    Ingat saya
                </label>

                <button type="submit"
                    class="w-full rounded-xl bg-red-600 py-4 text-sm font-bold tracking-wide text-white shadow-lg shadow-red-950/30 transition hover:bg-red-700 active:scale-[0.99]">
                    MASUK SEBAGAI ADMIN
                </button>
            </form>

            <div class="mt-7 border-t border-white/10 pt-6 text-center">
                <p class="text-xs leading-6 text-gray-500">
                    Halaman ini khusus untuk administrator FNARO.
                    Pendaftaran Admin tidak tersedia untuk publik.
                </p>

                <a href="{{ route('login') }}"
                   class="mt-5 inline-block text-sm font-semibold text-gray-400 transition hover:text-white">
                    ← Kembali ke Login Pengguna
                </a>
            </div>

        </div>

        <p class="mt-8 text-center text-xs text-gray-600">
            © {{ date('Y') }} FNARO · Administrator Panel
        </p>

    </main>
@include('partials.password-toggle-script')
</body>
</html>
