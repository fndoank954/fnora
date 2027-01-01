<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Data Coach | FNARO Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="min-h-screen lg:flex">

    @include('admin.partials.sidebar')

    <main class="min-w-0 flex-1 px-4 py-6 sm:px-7 lg:ml-64 lg:px-10 lg:py-10">

        <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                    Manajemen Coach
                </p>
                <h1 class="mt-2 text-2xl font-black sm:text-3xl">
                    Data Coach
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Daftar seluruh coach dan jumlah atlet binaan yang sedang dibina.
                </p>
            </div>

            <div class="rounded-xl border border-white/10 bg-[#0D111C] px-4 py-3 text-sm font-semibold">
                Total Coach: <span class="text-red-400">{{ number_format($totalCoach) }}</span>
            </div>
        </header>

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

        <section class="rounded-2xl border border-white/10 bg-[#0D111C] p-5 sm:p-6">
            <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold">Daftar Coach & Atlet Binaan</h2>
                    <p class="mt-1 text-xs text-gray-500">Menampilkan jumlah atlet binaan aktif untuk setiap coach.</p>
                </div>

                <form action="{{ route('admin.coaches.index') }}" method="GET" class="flex gap-2">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau email coach..."
                        class="w-64 rounded-xl border border-white/10 bg-[#080B13] px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:border-red-500 focus:outline-none"
                    >
                    <button type="submit" class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                        Cari
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-white/10 text-xs uppercase text-gray-400">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Nama Coach</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Atlet Dibina</th>
                            <th class="px-4 py-3">Daftar Atlet Binaan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($coaches as $coach)
                            @php
                                $activeAthletes = $coach->coachingAsCoach;
                            @endphp
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-4 py-3 font-mono text-xs text-gray-400">{{ $coach->code }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $coach->name }}</td>
                                <td class="px-4 py-3 text-gray-400">{{ $coach->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold">
                                        {{ $activeAthletes->count() }} atlet
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-300">
                                    @if ($activeAthletes->isEmpty())
                                        <span class="text-gray-500">Belum ada atlet binaan aktif</span>
                                    @else
                                        {{ $activeAthletes->pluck('athlete.name')->filter()->implode(', ') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($coach->is_active)
                                        <span class="rounded-full bg-green-500/15 px-3 py-1 text-xs font-semibold text-green-400">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-gray-500/20 px-3 py-1 text-xs font-semibold text-gray-400">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('admin.coaches.toggle', $coach) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-200 hover:bg-white/10">
                                                {{ $coach->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.delete', $coach) }}" method="POST" onsubmit="return confirm('Hapus akun coach ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-red-600/20 px-3 py-1.5 text-xs font-semibold text-red-400 hover:bg-red-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada data coach.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $coaches->links() }}
            </div>
        </section>

    </main>
</div>

</body>
</html>
