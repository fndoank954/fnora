<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Atlet Binaan (Coach) - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; font-family: Arial, sans-serif; background: #f5f6f8; color: #18202d; max-width: 100%; overflow-x: hidden; }
        .main { margin-left: 250px; padding: 32px 38px; min-width: 0; }
        .page-label { color: #818b9a; font-size: 13px; margin-bottom: 7px; }
        .page-title { font-size: 27px; font-weight: 800; margin: 0; }
        .page-description { color: #778293; font-size: 13px; line-height: 1.7; margin-top: 8px; }
        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
            margin-top: 22px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; padding: 11px 12px; border-bottom: 1px solid #e8ebef; color: #7b8796; font-size: 12px; }
        td { padding: 14px 12px; border-bottom: 1px solid #f1f3f6; vertical-align: middle; }
        .pill {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .btn-outline {
            border: 1px solid #dce1e8;
            border-radius: 7px;
            background: #fff;
            color: #18202d;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 14px;
            text-decoration: none;
        }
        .guide-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #475569;
            margin-bottom: 16px;
            line-height: 1.7;
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="page-label">ATLET BINAAN</div>
        <h1 class="page-title">Lihat Atlet Binaan (Coach)</h1>
        <p class="page-description">Daftar atlet binaan aktif, jumlah video yang telah dianalisis, serta akses ke halaman analisis dan komentar.</p>

        <section class="card">
            <h2 style="margin:0 0 4px;font-size:16px;">Daftar Atlet Binaan</h2>
            <p style="margin:0 0 12px;color:#7b8796;font-size:12px;">Klik tombol "Lihat" untuk membuka halaman daftar analisis video milik atlet.</p>

            <div class="guide-box">
                <strong>Petunjuk Pemantauan Atlet Binaan:</strong><br>
                1. Daftar ini menampilkan atlet yang sudah berstatus <strong>Approved</strong> pada menu Pembinaan.<br>
                2. Klik <strong>Lihat</strong> pada baris atlet untuk memeriksa video pertandingan, hasil analisis AI, serta memberikan komentar evaluasi.
            </div>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Atlet</th>
                            <th>Jumlah Video Dianalisis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($athletes as $athlete)
                            <tr>
                                <td style="font-family:monospace;color:#64748b;">{{ $athlete->code }}</td>
                                <td><strong>{{ $athlete->username ?: $athlete->name }}</strong></td>
                                <td><span class="pill">{{ $athlete->analyses_count }} analisis</span></td>
                                <td>
                                    <a href="{{ route('video-analysis.athlete', $athlete) }}" class="btn-outline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;color:#7b8796;padding:24px;">
                                    Belum ada atlet binaan aktif. Ajukan atau setujui atlet di menu Pembinaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
