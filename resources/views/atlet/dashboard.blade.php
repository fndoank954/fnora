<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Atlet - FNARO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #18202d;
        }

        .app {
            min-height: 100vh;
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
            margin-bottom: 32px;
        }

        .page-label {
            color: #818b9a;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 750;
            margin: 0;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 12px;
            padding: 10px 14px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #fce8e9;
            color: #d52e3b;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .profile-role {
            color: #8993a1;
            font-size: 11px;
            margin-top: 4px;
        }

        .welcome {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 15px;
            padding: 27px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;
            margin: 0 0 9px;
        }

        .welcome p {
            color: #778293;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .section-title {
            font-size: 17px;
            font-weight: 750;
            margin: 28px 0 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 20px;
        }

        .stat-label {
            color: #7b8796;
            font-size: 12px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            margin-top: 13px;
        }

        .stat-note {
            color: #a0a8b3;
            font-size: 11px;
            margin-top: 6px;
        }

        .content-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 24px;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            display: grid;
            place-items: center;
            background: #f1f3f6;
            border-radius: 15px;
            font-size: 25px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin: 0 0 8px;
        }

        .empty-state p {
            color: #8993a1;
            font-size: 13px;
            margin: 0;
            line-height: 1.7;
        }

        .footer {
            color: #9aa3af;
            font-size: 11px;
            margin-top: 35px;
            text-align: center;
        }

        @media (max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 0;
                padding: 20px 16px;
            }
        }

        @media (max-width: 700px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 23px;
            }

            .profile {
                width: 100%;
            }

            .welcome {
                padding: 21px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 23px;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="app">

        @include('atlet.partials.sidebar')

        <main class="main">

            <header class="topbar">
                <div>
                    <div class="page-label">HALAMAN ATLET</div>
                    <h1 class="page-title">Dashboard</h1>
                </div>

                <div class="profile">
                    <div class="avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="profile-name">{{ $user->name }}</div>
                        <div class="profile-role">Atlet FNARO</div>
                    </div>
                </div>
            </header>

            <section class="welcome">
                <h2>Selamat datang, {{ $user->name }}!</h2>

                <p>
                    Selamat datang di FNARO. Pantau pertandingan,
                    evaluasi kemampuan, dan kembangkan performa bela
                    dirimu melalui analisis pertandingan.
                </p>
            </section>

            <h2 class="section-title">Ringkasan Aktivitas</h2>

            <section class="stats">

                <div class="stat-card">
                    <div class="stat-label">Total Pertandingan</div>
                    <div class="stat-number">{{ $totalPertandingan }}</div>
                    <div class="stat-note">Pertandingan tercatat</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Analisis</div>
                    <div class="stat-number">{{ $totalAnalisis }}</div>
                    <div class="stat-note">Analisis tersedia</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Kemenangan</div>
                    <div class="stat-number">{{ $totalMenang }}</div>
                    <div class="stat-note">Hasil pertandingan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Kekalahan</div>
                    <div class="stat-number">{{ $totalKalah }}</div>
                    <div class="stat-note">Hasil pertandingan</div>
                </div>

            </section>

            <h2 class="section-title">Aktivitas Pertandingan Terbaru</h2>

            <section class="content-card">
                <div class="empty-state">
                    <div class="empty-icon">▤</div>

                    <h3>Belum ada pertandingan</h3>

                    <p>
                        Pertandingan yang kamu tambahkan nantinya
                        akan ditampilkan di bagian ini.
                    </p>
                </div>
            </section>

            <div class="footer">
                © {{ date('Y') }} FNARO — Martial Arts Analytics Platform
            </div>

        </main>

    </div>
</body>
</html>
