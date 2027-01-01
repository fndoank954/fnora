
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis - FNARO</title>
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

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 27px 0;
        }

        .summary-card, .content-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
        }

        .summary-card { padding: 21px; }

        .summary-label {
            color: #7b8796;
            font-size: 12px;
        }

        .summary-value {
            font-size: 27px;
            font-weight: 800;
            margin-top: 12px;
        }

        .content-card {
            overflow: hidden;
            margin-bottom: 24px;
        }

        .section-header {
            padding: 21px 23px;
            border-bottom: 1px solid #e8ebef;
        }

        .section-header h2 {
            margin: 0;
            font-size: 16px;
        }

        .section-header p {
            color: #8993a1;
            font-size: 12px;
            margin: 7px 0 0;
        }

        .match-list { padding: 5px 23px; }

        .match-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .match-item:last-child { border-bottom: none; }

        .match-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .match-meta {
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
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-waiting {
            background: #fff4e5;
            color: #b7791f;
        }

        .status-processing {
            background: #e8f1ff;
            color: #2862a8;
        }

        .status-completed {
            background: #e8f7ed;
            color: #176b37;
        }

        .status-failed {
            background: #fff0f0;
            color: #a12626;
        }

        .action-button {
            display: inline-block;
            background: #e43a46;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .action-button:hover { background: #c92e3a; }

        .secondary-button {
            display: inline-block;
            background: #edf0f4;
            color: #344054;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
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
            max-width: 480px;
            margin: 0 auto;
            color: #8993a1;
            font-size: 13px;
            line-height: 1.7;
        }

        .notice {
            padding: 15px 17px;
            margin: 22px 0;
            background: #fff8e8;
            border: 1px solid #f2dfb5;
            border-radius: 10px;
            color: #806126;
            font-size: 12px;
            line-height: 1.7;
        }

        .success-message {
            background: #e8f7ed;
            color: #176b37;
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #fff0f0;
            color: #a12626;
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .pagination {
            padding: 15px 22px;
            border-top: 1px solid #edf0f4;
        }

        @media (max-width: 900px) {
            .summary-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .page-title { font-size: 23px; }

            .summary-grid { grid-template-columns: 1fr; }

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
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @if ($errors->has('analysis'))
            <div class="error-message">{{ $errors->first('analysis') }}</div>
        @endif

        <div class="page-label">HALAMAN ATLET</div>
        <h1 class="page-title">Analisis Pertandingan</h1>

        <p class="page-description">
            Persiapkan pertandingan untuk dianalisis dan pantau status
            setiap permintaan analisis yang sudah dibuat.
        </p>

        <div class="notice">
            <strong>Informasi:</strong>
            Mesin AI belum terintegrasi. Untuk sementara, FNARO menyimpan
            permintaan analisis dan menampilkan statusnya. Hasil penilaian
            teknik baru tersedia setelah mesin AI selesai dibangun.
        </div>

        <section class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Pertandingan dengan Video</div>
                <div class="summary-value">{{ $matches->total() }}</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Video pada Halaman Ini</div>
                <div class="summary-value">{{ $totalVideo }}</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Total Permintaan Analisis</div>
                <div class="summary-value">{{ $totalAnalyses }}</div>
            </div>
        </section>

        <section class="content-card">
            <div class="section-header">
                <h2>Riwayat Permintaan Analisis</h2>
                <p>Lihat status dan detail setiap permintaan yang telah dibuat.</p>
            </div>

            @forelse ($analyses as $analysis)
                @php
                    $statusLabels = [
                        'menunggu_mesin_ai' => 'Menunggu Mesin AI',
                        'diproses' => 'Sedang Diproses',
                        'selesai' => 'Selesai',
                        'gagal' => 'Gagal',
                    ];

                    $statusClasses = [
                        'menunggu_mesin_ai' => 'status-waiting',
                        'diproses' => 'status-processing',
                        'selesai' => 'status-completed',
                        'gagal' => 'status-failed',
                    ];
                @endphp

                <div class="match-list">
                    <div class="match-item">
                        <div>
                            <div class="match-title">
                                {{ $analysis->match->title ?? 'Pertandingan tidak tersedia' }}
                                <span style="color:#8993a1;font-weight:400;">
                                    · Analisis #{{ $analysis->id }}
                                </span>
                            </div>

                            <div class="match-meta">
                                <span>
                                    Cabang:
                                    {{ ucwords(str_replace('_', ' ', $analysis->match->discipline ?? '-')) }}
                                </span>
                                <span>
                                    Tingkat: {{ ucfirst($analysis->skill_level) }}
                                </span>
                                <span>
                                    Dibuat:
                                    {{ $analysis->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>

                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                            <span class="status {{ $statusClasses[$analysis->status] ?? 'status-waiting' }}">
                                {{ $statusLabels[$analysis->status] ?? ucfirst(str_replace('_', ' ', $analysis->status)) }}
                            </span>

                            <a href="{{ route('analysis.result', $analysis->id) }}"
                               class="action-button">
                                Hasil Analisis
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">◉</div>
                    <h3>Belum Ada Permintaan Analisis</h3>
                    <p>
                        Setelah kamu memilih peserta dan video pertandingan,
                        permintaan analisis akan muncul di bagian ini.
                    </p>
                </div>
            @endforelse

            @if ($analyses->hasPages())
                <div class="pagination">
                    {{ $analyses->links() }}
                </div>
            @endif
        </section>

        <section class="content-card">
            <div class="section-header">
                <h2>Pertandingan yang Bisa Dianalisis</h2>
                <p>Pilih pertandingan untuk menentukan peserta dan video yang akan dianalisis.</p>
            </div>

            @forelse ($matches as $match)
                <div class="match-list">
                    <div class="match-item">
                        <div>
                            <div class="match-title">{{ $match->title }}</div>

                            <div class="match-meta">
                                <span>
                                    Cabang:
                                    {{ ucwords(str_replace('_', ' ', $match->discipline)) }}
                                </span>
                                <span>Babak: {{ $match->rounds->count() }}</span>
                                <span>
                                    Video:
                                    {{ $match->rounds->sum(fn ($round) => $round->videos->count()) }}
                                </span>
                                <span>
                                    Tanggal:
                                    {{ $match->match_date
                                        ? \Carbon\Carbon::parse($match->match_date)->format('d M Y')
                                        : 'Belum diisi' }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('analysis.show', $match->id) }}"
                           class="action-button">
                            Siapkan Analisis
                        </a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">◉</div>
                    <h3>Belum Ada Video untuk Dianalisis</h3>
                    <p>
                        Pertandingan yang sudah memiliki video akan
                        ditampilkan di halaman ini setelah kamu mengunggahnya.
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
