
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertandingan - FNARO</title>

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
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 32px;
        }

        .page-label {
            color: #818b9a;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .page-title {
            color: #18202d;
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

        .add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            background: #e43a46;
            color: #fff;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .add-button:hover {
            background: #c92f3b;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 20px;
        }

        .summary-label {
            color: #7b8796;
            font-size: 12px;
        }

        .summary-value {
            color: #18202d;
            font-size: 27px;
            font-weight: 800;
            margin-top: 13px;
        }

        .content-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 21px 23px;
            border-bottom: 1px solid #e8ebef;
        }

        .section-header h2 {
            color: #18202d;
            font-size: 16px;
            margin: 0;
        }

        .section-header span {
            color: #8993a1;
            font-size: 11px;
        }

        .match-list {
            padding: 5px 23px;
        }

        .match-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .match-item:last-child {
            border-bottom: none;
        }

        .match-main {
            min-width: 0;
        }

        .match-title {
            color: #18202d;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
            overflow-wrap: anywhere;
        }

        .match-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 15px;
            color: #8993a1;
            font-size: 11px;
        }

        .match-status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            background: #fff4e5;
            color: #b7791f;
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
            margin: 0 auto 15px;
            display: grid;
            place-items: center;
            background: #f1f3f6;
            border-radius: 15px;
            font-size: 25px;
        }

        .empty-state h3 {
            color: #18202d;
            font-size: 16px;
            margin: 0 0 8px;
        }

        .empty-state p {
            color: #8993a1;
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 20px;
        }

        .pagination {
            padding: 15px 22px;
            border-top: 1px solid #edf0f4;
        }

        @media (max-width: 900px) {
            .main {
                padding: 25px 22px;
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 23px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 16px;
            }

            .section-header {
                padding: 17px;
            }

            .match-list {
                padding: 4px 16px;
            }

            .match-item {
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

            <header class="topbar">
                <div>
                    <div class="page-label">HALAMAN ATLET</div>

                    <h1 class="page-title">Pertandingan Saya</h1>

                    <p class="page-description">
                        Kelola video pertandingan dan siapkan proses
                        analisis bela diri Anda.
                    </p>
                </div>

                <a href="{{ route('matches.create') }}" class="add-button">
                    ＋ Tambah Pertandingan
                </a>
            </header>

            <section class="summary-grid">

                <div class="summary-card">
                    <div class="summary-label">Total Pertandingan</div>
                    <div class="summary-value">
                        {{ $matches->total() }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Total Babak</div>
                    <div class="summary-value">
                        {{ $matches->getCollection()->sum(fn ($match) => $match->rounds->count()) }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Total Video</div>
                    <div class="summary-value">
                        {{ $matches->getCollection()->sum(fn ($match) => $match->rounds->sum(fn ($round) => $round->videos->count())) }}
                    </div>
                </div>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h2>Daftar Pertandingan</h2>
                    <span>{{ $matches->total() }} pertandingan tersimpan</span>
                </div>

                @forelse ($matches as $match)

                    <div class="match-list">
                        <div class="match-item">

                            <div class="match-main">

                                <div class="match-title">
                                    {{ $match->title }}
                                </div>

                                <div class="match-meta">

                                    <span>
                                        Cabang:
                                        {{ ucwords(str_replace('_', ' ', $match->discipline)) }}
                                    </span>

                                    <span>
                                        Tanggal:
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

                                </div>
                            </div>

                            <span class="match-status">
                                {{ ucfirst(str_replace('_', ' ', $match->status)) }}
                            </span>

                        </div>
                    </div>

                @empty

                    <div class="empty-state">

                        <div class="empty-icon">▤</div>

                        <h3>Belum Ada Pertandingan</h3>

                        <p>
                            Anda belum menambahkan pertandingan.
                            Mulai dengan mengunggah video pertandingan
                            pertama Anda.
                        </p>

                        <a href="{{ route('matches.create') }}" class="add-button">
                            ＋ Tambah Pertandingan
                        </a>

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
