<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080B13">
    <title>{{ $martialArt ? 'Edit' : 'Tambah' }} Cabang Bela Diri | FNARO Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#080B13] font-sans text-white">

<div class="min-h-screen lg:flex">

    @include('admin.partials.sidebar')

    <main class="min-w-0 flex-1 px-4 py-6 sm:px-7 lg:ml-64 lg:px-10 lg:py-10">

        <header class="mb-8">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">Master Data</p>
            <h1 class="mt-2 text-2xl font-black sm:text-3xl">
                {{ $martialArt ? 'Edit Cabang Bela Diri' : 'Tambah Cabang Bela Diri' }}
            </h1>
        </header>

        <section class="max-w-xl rounded-2xl border border-white/10 bg-[#0D111C] p-6">
            <form action="{{ $martialArt ? route('master.martial-arts.update', $martialArt) : route('master.martial-arts.store') }}" method="POST" class="space-y-5">
                @csrf
                @if ($martialArt)
                    @method('PUT')
                @endif

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-300">Kode Cabang</label>
                    <input type="text" name="code" value="{{ old('code', $martialArt?->code) }}" placeholder="Contoh: PS01"
                           class="w-full rounded-xl border border-white/10 bg-[#080B13] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-red-500 focus:outline-none">
                    @error('code') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-300">Nama Cabang</label>
                    <input type="text" name="name" value="{{ old('name', $martialArt?->name) }}" placeholder="Contoh: Pencak Silat"
                           class="w-full rounded-xl border border-white/10 bg-[#080B13] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-red-500 focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $martialArt?->is_active ?? true) ? 'checked' : '' }}
                           class="h-4 w-4 rounded border-white/20 bg-[#080B13] text-red-600 focus:ring-red-500">
                    Status Aktif
                </label>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('master.martial-arts.index') }}"
                       class="rounded-xl border border-white/10 px-5 py-2.5 text-sm font-semibold text-gray-300 hover:bg-white/5">
                        Batal
                    </a>
                    <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-red-700">
                        Simpan
                    </button>
                </div>
            </form>
        </section>

    </main>
</div>

</body>
</html>
