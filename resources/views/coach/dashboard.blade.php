<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Coach - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #18202d;
            max-width: 100%;
            overflow-x: hidden;
        }
        .main {
            margin-left: 250px;
            padding: 32px 38px;
            min-width: 0;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .page-label {
            color: #818b9a;
            font-size: 13px;
            margin-bottom: 7px;
        }
        .page-title {
            font-size: 27px;
            font-weight: 800;
            margin: 0;
        }
        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 12px;
            padding: 10px 15px;
        }
        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #101827;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 26px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 21px;
        }
        .stat-label {
            color: #7b8796;
            font-size: 12px;
        }
        .stat-number {
            font-size: 28px;
            font-weight: 800;
            margin-top: 12px;
        }
        .welcome {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 14px;
            padding: 26px;
        }
        .welcome h2 {
            margin: 0 0 8px;
            font-size: 18px;
        }
        .welcome p {
            color: #778293;
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 18px;
        }
        .action-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: #e43a46;
            color: #fff;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }
        .btn-secondary {
            background: #fff;
            color: #18202d;
            border: 1px solid #dce1e8;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }
        @media (max-width: 1050px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .page-title { font-size: 22px; }
            .profile { width: 100%; }
            .stats { gap: 10px; }
            .stat-card { padding: 16px; }
            .stat-number { font-size: 23px; }
        }
        @media (max-width: 380px) {
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <div class="page-label">RINGKASAN COACH</div>
                <h1 class="page-title">Dashboard Coach</h1>
            </div>

            <div class="profile">
                <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div>
                    <div style="font-size:13px;font-weight:700;">{{ $user->name }}</div>
                    <div style="font-size:11px;color:#7b8796;">Coach · {{ $user->code }}</div>
                </div>
            </div>
        </div>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-label">Atlet Binaan Aktif</div>
                <div class="stat-number">{{ $totalAtlet }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pengajuan Menunggu</div>
                <div class="stat-number">{{ $pendingCount }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Program Jadwal Latihan</div>
                <div class="stat-number">{{ $programCount }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Video Atlet Dianalisis</div>
                <div class="stat-number">{{ $analysisCount }}</div>
            </div>
        </section>

        <section class="welcome">
            <h2>Selamat datang, Coach {{ $user->name }}</h2>
            <p>Kelola atlet binaan Anda, buat program jadwal latihan terstruktur, serta pantau dan berikan evaluasi pada hasil analisis video pertandingan atlet.</p>
            <div class="action-links">
                <a href="{{ route('coaching.index') }}" class="btn-primary">Kelola Pembinaan</a>
                <a href="{{ route('training.index') }}" class="btn-secondary">Program & Jadwal Latihan</a>
                <a href="{{ route('video-analysis.index') }}" class="btn-secondary">Lihat Atlet Binaan</a>
            </div>
        </section>
    </main>
</div>
</body>
</html>
