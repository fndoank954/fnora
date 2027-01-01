<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>Kelas Tanding | FNARO Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="min-h-screen lg:flex">

    @include('admin.partials.sidebar')

    <main class="min-w-0 flex-1 px-4 py-6 sm:px-7 lg:ml-64 lg:px-10 lg:py-10">

        <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">Master Data</p>
                <h1 class="mt-2 text-2xl font-black sm:text-3xl">Kelas Tanding</h1>
            </div>

            <a href="{{ route('master.weight-classes.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">
                Tambah Kelas Tanding
            </a>
        </header>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <section class="rounded-2xl border border-white/10 bg-[#0D111C] p-5 sm:p-6">
            <form action="{{ route('master.weight-classes.index') }}" method="GET" class="mb-5 flex flex-wrap gap-2">
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kelas, kategori, atau jenis kelamin..."
                    class="w-full max-w-sm rounded-xl border border-white/10 bg-[#080B13] px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:border-red-500 focus:outline-none"
                >
                <button type="submit" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold hover:bg-white/20">
                    Cari
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-white/10 text-xs uppercase text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Nama Kelas</th>
                            <th class="px-4 py-3">Kategori / Nomor</th>
                            <th class="px-4 py-3">Jenis Kelamin</th>
                            <th class="px-4 py-3">Berat Badan (kg)</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($weightClasses as $item)
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-4 py-3 font-semibold">{{ $item->name }}</td>
                                <td class="px-4 py-3 text-gray-300">{{ $item->category ?: '-' }}</td>
                                <td class="px-4 py-3 text-gray-300">{{ $item->gender }}</td>
                                <td class="px-4 py-3 tabular-nums text-gray-300">
                                    {{ number_format((float) $item->min_weight, 2) }} - {{ number_format((float) $item->max_weight, 2) }} kg
                                </td>
                                <td class="px-4 py-3">
                                    @if ($item->is_active)
                                        <span class="rounded-full bg-green-500/15 px-3 py-1 text-xs font-semibold text-green-400">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-gray-500/20 px-3 py-1 text-xs font-semibold text-gray-400">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('master.weight-classes.toggle', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-200 hover:bg-white/10">
                                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('master.weight-classes.edit', $item) }}"
                                           class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-200 hover:bg-white/10">
                                            Edit
                                        </a>

                                        <form action="{{ route('master.weight-classes.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus kelas tanding ini?')">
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
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada data kelas tanding.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $weightClasses->links() }}
            </div>
        </section>

    </main>
</div>

</body>
</html>
