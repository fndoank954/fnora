@include('partials.theme-styles')

<aside class="border-b border-white/10 bg-[#0D111C] lg:fixed lg:inset-y-0 lg:left-0 lg:z-20 lg:flex lg:w-64 lg:flex-col lg:border-b-0 lg:border-r">

    <div class="flex items-center justify-between px-5 py-5 lg:block lg:px-6">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/fnaro-logo.png') }}"
                 alt="FNARO"
                 class="h-10 w-auto object-contain">
        </a>

        <span class="rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-red-400 lg:mt-5 lg:inline-block">
            Admin Panel
        </span>
    </div>

    <nav class="flex gap-2 overflow-x-auto px-4 pb-4 lg:flex-1 lg:flex-col lg:px-4 lg:pt-6">

        <a href="{{ route('admin.dashboard') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>▦</span>
            Dashboard
        </a>

        <a href="{{ route('admin.athletes.index') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.athletes.*') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>♙</span>
            Atlet
        </a>

        <a href="{{ route('admin.coaches.index') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.coaches.*') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>♟</span>
            Coach
        </a>

        <a href="{{ route('master.martial-arts.index') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('master.martial-arts.*') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>◈</span>
            Cabang Bela Diri
        </a>

        <a href="{{ route('master.weight-classes.index') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('master.weight-classes.*') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>▤</span>
            Kelas Tanding
        </a>

        <a href="{{ route('admin.users') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.users*') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>☰</span>
            Data Pengguna
        </a>

        <a href="{{ route('admin.profile') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.profile*') ? 'bg-red-600/10 text-red-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>⚙</span>
            Profil Admin
        </a>

    </nav>

    <div class="hidden border-t border-white/10 p-5 lg:block">
        <button type="button" onclick="toggleAppTheme()"
            class="mb-3 flex w-full items-center justify-between rounded-xl border border-white/10 px-4 py-2.5 text-xs font-semibold text-gray-300 transition hover:border-red-500/40">
            <span>Tampilan</span>
            <span>
                <span data-theme-icon>{{ (auth()->user()->theme ?: 'light') === 'dark' ? '🌙' : '☀️' }}</span>
                <span data-theme-label>{{ (auth()->user()->theme ?: 'light') === 'dark' ? 'Mode Gelap' : 'Mode Cerah' }}</span>
            </span>
        </button>

        <div class="mb-4">
            <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="mt-1 text-xs text-gray-500">Administrator</p>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full rounded-xl border border-white/10 px-4 py-3 text-left text-sm font-semibold text-gray-400 transition hover:border-red-500/40 hover:bg-red-500/5 hover:text-red-400">
                Keluar dari Admin
            </button>
        </form>
    </div>
</aside>
