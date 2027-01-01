
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Data Pengguna | FNARO Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="min-h-screen lg:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')

    <!-- KONTEN -->
    <main class="min-w-0 flex-1 px-4 py-6 sm:px-7 lg:ml-64 lg:px-10 lg:py-10">

        <header class="mb-8">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                User Management
            </p>

            <h1 class="mt-2 text-2xl font-black sm:text-3xl">
                Data Pengguna
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Kelola akun Atlet dan Pelatih yang terdaftar di FNARO.
            </p>
        </header>

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <!-- FILTER -->
        <section class="mb-6 rounded-2xl border border-white/10 bg-[#0D111C] p-4 sm:p-5">

            <form action="{{ route('admin.users') }}" method="GET"
                  class="grid grid-cols-1 gap-3 md:grid-cols-[1fr_190px_auto]">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, username, atau email..."
                    class="w-full min-w-0 rounded-xl border border-white/10 bg-[#111827] px-4 py-3 text-base text-white outline-none placeholder:text-gray-600 focus:border-red-500 sm:text-sm"
                >

                <select name="role"
                        class="w-full rounded-xl border border-white/10 bg-[#111827] px-4 py-3 text-base text-white outline-none focus:border-red-500 sm:text-sm">
                    <option value="">Semua Peran</option>
                    <option value="atlet" @selected(request('role') === 'atlet')>Atlet</option>
                    <option value="pelatih" @selected(request('role') === 'pelatih')>Pelatih</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold transition hover:bg-red-700 md:flex-none">
                        Cari
                    </button>

                    <a href="{{ route('admin.users') }}"
                       class="flex flex-1 items-center justify-center rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-gray-400 transition hover:bg-white/5 md:flex-none">
                        Reset
                    </a>
                </div>

            </form>
        </section>

        <!-- TABEL -->
        <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#0D111C]">

            <div class="flex items-center justify-between border-b border-white/10 p-5 sm:p-6">
                <div>
                    <h2 class="text-lg font-bold">Daftar Akun</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Ditemukan {{ $users->total() }} pengguna.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">

                    <thead class="bg-white/[0.03] text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Pengguna</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Peran</th>
                            <th class="px-6 py-4">Tanggal Daftar</th>
                            <th class="px-6 py-4 text-right">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/5">

                        @forelse ($users as $user)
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

                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.users.delete', $user) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg border border-red-500/20 bg-red-500/5 px-3 py-2 text-xs font-semibold text-red-400 transition hover:bg-red-500/15">
                                            Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="font-semibold text-gray-400">
                                        Pengguna tidak ditemukan.
                                    </p>
                                    <p class="mt-2 text-xs text-gray-600">
                                        Coba ubah kata pencarian atau filter.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/10 p-5">
                {{ $users->links() }}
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
