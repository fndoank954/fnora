
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Dashboard Admin | FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="min-h-screen lg:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')

    <!-- KONTEN -->
    <main class="min-w-0 flex-1 px-4 py-6 sm:px-7 lg:ml-64 lg:px-10 lg:py-10">

        <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Overview
                </p>

                <h1 class="mt-2 text-2xl font-black sm:text-3xl">
                    Dashboard Admin
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Selamat datang, {{ auth()->user()->name }}.
                </p>
            </div>

            <div class="rounded-xl border border-white/10 bg-[#0D111C] px-4 py-3">
                <p class="text-xs text-gray-500">Status akun</p>
                <p class="mt-1 flex items-center gap-2 text-sm font-semibold text-green-400">
                    <span class="h-2 w-2 rounded-full bg-green-400"></span>
                    Administrator aktif
                </p>
            </div>
        </header>

        <!-- STATISTIK -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <div class="rounded-2xl border border-white/10 bg-[#0D111C] p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-400">Total Pengguna</p>
                    <span class="rounded-xl bg-blue-500/10 px-3 py-2 text-blue-400">♙</span>
                </div>

                <p class="mt-5 text-3xl font-black tabular-nums">
                    {{ number_format($totalPengguna) }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Seluruh Atlet dan Pelatih
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#0D111C] p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-400">Total Atlet</p>
                    <span class="rounded-xl bg-red-500/10 px-3 py-2 text-red-400">A</span>
                </div>

                <p class="mt-5 text-3xl font-black tabular-nums">
                    {{ number_format($totalAtlet) }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Akun dengan peran Atlet
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#0D111C] p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-400">Total Pelatih</p>
                    <span class="rounded-xl bg-yellow-500/10 px-3 py-2 text-yellow-400">P</span>
                </div>

                <p class="mt-5 text-3xl font-black tabular-nums">
                    {{ number_format($totalPelatih) }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Akun dengan peran Pelatih
                </p>
            </div>

        </section>

        <!-- PENGGUNA TERBARU -->
        <section class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-[#0D111C]">

            <div class="flex flex-col justify-between gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:p-6">
                <div>
                    <h2 class="text-lg font-bold">Pengguna Terbaru</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Lima akun terakhir yang terdaftar.
                    </p>
                </div>

                <a href="{{ route('admin.users') }}"
                   class="text-sm font-semibold text-red-400 hover:text-red-300">
                    Lihat semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-white/[0.03] text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Pengguna</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Peran</th>
                            <th class="px-6 py-4">Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/5">
                        @forelse ($penggunaTerbaru as $user)
                            <tr class="transition hover:bg-white/[0.02]">
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ '@'.$user->username }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-gray-400">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-lg px-3 py-1 text-xs font-bold
                                        {{ $user->role === 'atlet'
                                            ? 'bg-red-500/10 text-red-400'
                                            : 'bg-yellow-500/10 text-yellow-400' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-400">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                    Belum ada pengguna yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- LOGOUT MOBILE -->
        <div class="mt-8 lg:hidden">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl border border-white/10 px-4 py-3 text-sm font-semibold text-gray-400 hover:border-red-500/40 hover:text-red-400">
                    Keluar dari Admin
                </button>
            </form>
        </div>

        <p class="mt-8 text-center text-xs text-gray-600">
            © {{ date('Y') }} FNARO · Administrator Panel
        </p>

    </main>
</div>

</body>
</html>
