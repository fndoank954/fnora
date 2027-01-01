
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - FNARO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #18202d;
        }

        .main {
            margin-left: 250px;
            padding: 32px 38px;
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

        .page-description {
            color: #778293;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .summary-card,
        .content-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
        }

        .summary-card {
            padding: 21px;
            margin: 27px 0;
        }

        .summary-label {
            color: #7b8796;
            font-size: 12px;
        }

        .summary-value {
            font-size: 27px;
            font-weight: 800;
            margin-top: 12px;
        }

        .content-card { overflow: hidden; }

        .section-header {
            padding: 21px 23px;
            border-bottom: 1px solid #e8ebef;
        }

        .section-header h2 {
            margin: 0;
            font-size: 16px;
        }

        .history-list { padding: 5px 23px; }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .history-item:last-child { border-bottom: none; }

        .history-title {
            color: #18202d;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .history-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 15px;
            color: #8993a1;
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            background: #eef2f7;
            color: #53657b;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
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
            line-height: 1.7;
            margin: 0;
        }

        .pagination {
            padding: 15px 22px;
            border-top: 1px solid #edf0f4;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .page-title { font-size: 23px; }

            .history-item {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="app">

    @include('atlet.partials.sidebar')

    <main class="main">

        <div class="page-label">HALAMAN ATLET</div>
        <h1 class="page-title">Riwayat Pertandingan</h1>

        <p class="page-description">
            Lihat kembali daftar pertandingan dan video yang pernah
            kamu unggah ke FNARO.
        </p>

        <div class="summary-card">
            <div class="summary-label">Total Pertandingan Tersimpan</div>
            <div class="summary-value">{{ $matches->total() }}</div>
        </div>

        <section class="content-card">

            <div class="section-header">
                <h2>Riwayat Aktivitas Pertandingan</h2>
            </div>

            @forelse ($matches as $match)
                <div class="history-list">
                    <div class="history-item">

                        <div>
                            <div class="history-title">
                                {{ $match->title }}
                            </div>

                            <div class="history-meta">
                                <span>
                                    Cabang:
                                    {{ ucwords(str_replace('_', ' ', $match->discipline)) }}
                                </span>

                                <span>
                                    Tanggal pertandingan:
                                    {{ $match->match_date
                                        ? \Carbon\Carbon::parse($match->match_date)->format('d M Y')
                                        : 'Belum diisi' }}
                                </span>

                                <span>
                                    Babak: {{ $match->rounds->count() }}
                                </span>

                                <span>
                                    Video:
                                    {{ $match->rounds->sum(fn ($round) => $round->videos->count()) }}
                                </span>

                                <span>
                                    Diunggah:
                                    {{ $match->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>

                        <span class="status">
                            {{ ucfirst(str_replace('_', ' ', $match->status)) }}
                        </span>

                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">▤</div>
                    <h3>Belum Ada Riwayat</h3>
                    <p>
                        Pertandingan yang kamu unggah akan tersimpan
                        dan ditampilkan di halaman riwayat ini.
                    </p>
                </div>
            @endforelse

            @if ($matches->hasPages())
                <div class="pagination">
                    {{ $matches->links() }}
                </div>
            @endif

        </section>

    </main>
</div>
</body>
</html>
