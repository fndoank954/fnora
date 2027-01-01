@include('partials.theme-styles')

<div class="mobile-topbar">
    <button type="button" class="mobile-menu-btn" onclick="openMobileSidebar()" aria-label="Buka Menu">
        <span style="font-size:20px;line-height:1;">☰</span>
    </button>
    <div class="mobile-brand">
        <img src="{{ asset('images/fnaro-logo.png') }}" alt="FNARO Logo">
        <div>
            <div class="mobile-brand-name">FNARO</div>
            <div class="mobile-brand-sub">MARTIAL ARTS ANALYTICS</div>
        </div>
    </div>
</div>

<div id="sidebarBackdrop" class="sidebar-backdrop" onclick="closeMobileSidebar()"></div>

<aside id="appSidebar" class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/fnaro-logo.png') }}" alt="FNARO Logo">
        <div style="flex:1;min-width:0;">
            <div class="brand-name">FNARO</div>
            <div class="brand-subtitle">MARTIAL ARTS ANALYTICS</div>
        </div>
        <button type="button" class="sidebar-close-btn" onclick="closeMobileSidebar()" aria-label="Tutup Menu">&times;</button>
    </div>

    <div class="nav-title">MENU UTAMA</div>

    <nav>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>▦</span> Dashboard
        </a>

        <a href="{{ route('coaching.index') }}"
           class="nav-link {{ request()->routeIs('coaching.*') ? 'active' : '' }}">
            <span>♙</span> Pembinaan
        </a>

        @if(auth()->user()->role === 'pelatih')
            <a href="{{ route('video-analysis.index') }}"
               class="nav-link {{ request()->routeIs('video-analysis.*') || request()->routeIs('analysis.*') ? 'active' : '' }}">
                <span>◉</span> Lihat Atlet
            </a>
        @else
            <a href="{{ route('video-analysis.index') }}"
               class="nav-link {{ request()->routeIs('video-analysis.*') || request()->routeIs('analysis.*') ? 'active' : '' }}">
                <span>◉</span> Analisis
            </a>
        @endif

        <a href="{{ route('training.index') }}"
           class="nav-link {{ request()->routeIs('training.*') ? 'active' : '' }}">
            <span>▤</span> Jadwal Latihan
        </a>
    </nav>

    <div class="nav-title">AKUN</div>

    <nav>
        <a href="{{ route('profile.edit') }}"
           class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span>♟</span> {{ auth()->user()->role === 'pelatih' ? 'Profil Coach' : 'Profil Atlet' }}
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                ↪ &nbsp; Keluar dari akun
            </button>
        </form>
    </div>
</aside>

<style>
    .mobile-topbar {
        display: none;
    }

    .sidebar-backdrop {
        display: none;
    }

    .sidebar-close-btn {
        display: none;
    }

    .sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: 250px;
        height: 100vh;
        background: #101827;
        color: #fff;
        padding: 28px 18px;
        display: flex;
        flex-direction: column;
        z-index: 100;
        overflow-y: auto;
        box-sizing: border-box;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 8px 30px;
        border-bottom: 1px solid #293346;
    }

    .brand img {
        width: 43px;
        height: 43px;
        object-fit: contain;
    }

    .brand-name {
        font-size: 21px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .brand-subtitle {
        color: #9ca8b9;
        font-size: 11px;
        margin-top: 4px;
    }

    .nav-title {
        color: #8190a5;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin: 30px 10px 12px;
    }

    .sidebar nav {
        display: flex;
        flex-direction: column;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        border-radius: 9px;
        color: #b9c3d1;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 5px;
        box-sizing: border-box;
    }

    .nav-link:hover:not(.disabled) {
        background: #202d40;
        color: #fff;
    }

    .nav-link.active {
        color: #fff;
        background: #263449;
        border-left: 3px solid #e43a46;
    }

    .nav-link.disabled {
        opacity: .75;
        cursor: default;
    }

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid #293346;
        padding-top: 18px;
    }

    .logout-button {
        width: 100%;
        border: 0;
        background: transparent;
        color: #fca5a5;
        text-align: left;
        padding: 12px 14px;
        font-size: 14px;
        cursor: pointer;
    }

    @media (max-width: 900px) {
        .mobile-topbar {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 95;
            width: 100%;
            background: #101827;
            color: #fff;
            padding: 11px 16px;
            border-bottom: 1px solid #293346;
            box-sizing: border-box;
        }

        .mobile-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .mobile-brand img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .mobile-brand-name {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.8px;
            line-height: 1.1;
        }

        .mobile-brand-sub {
            font-size: 9px;
            color: #9ca8b9;
            margin-top: 2px;
        }

        .mobile-menu-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: #1e293b;
            color: #fff;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 0;
            cursor: pointer;
            flex-shrink: 0;
        }

        .sidebar-backdrop.open {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 998;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            max-width: 82vw;
            height: 100vh;
            padding: 20px 16px;
            z-index: 999;
            transform: translateX(-100%);
            transition: transform 0.24s ease;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar-close-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #293346;
            background: #1e293b;
            color: #fff;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
        }

        .brand {
            padding-bottom: 16px;
        }

        .nav-title {
            margin-top: 18px;
        }
    }
</style>

<script>
    function openMobileSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (sidebar) sidebar.classList.add('open');
        if (backdrop) backdrop.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (sidebar) sidebar.classList.remove('open');
        if (backdrop) backdrop.classList.remove('open');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMobileSidebar();
        }
    });
</script>
