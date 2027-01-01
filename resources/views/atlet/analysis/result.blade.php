
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Analisis - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($analysis->status === 'diproses')
        <meta http-equiv="refresh" content="10">
    @endif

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

        .back-link {
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
        }

        .page-title {
            font-size: 27px;
            margin: 16px 0 8px;
        }

        .description {
            color: #778293;
            font-size: 13px;
            line-height: 1.7;
        }

        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
            margin-top: 20px;
        }

        .card h2 {
            font-size: 16px;
            margin: 0 0 17px;
        }

        .status {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .waiting {
            background: #fff4e5;
            color: #b7791f;
        }

        .processing {
            background: #e8f1ff;
            color: #2862a8;
        }

        .completed {
            background: #e8f7ed;
            color: #176b37;
        }

        .failed {
            background: #fff0f0;
            color: #a12626;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .progress-track {
            height: 10px;
            background: #edf0f4;
            border-radius: 20px;
            overflow: hidden;
            margin: 17px 0 10px;
        }

        .progress-fill {
            height: 100%;
            background: #efcb42;
            border-radius: 20px;
            transition: width .3s ease;
        }

        .indeterminate {
            width: 35%;
            animation: moving 1.5s ease-in-out infinite alternate;
        }

        @keyframes moving {
            from { transform: translateX(0); }
            to { transform: translateX(180%); }
        }

        .muted {
            color: #8993a1;
            font-size: 12px;
            line-height: 1.7;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .info-item {
            background: #f7f8fa;
            padding: 15px;
            border-radius: 9px;
        }

        .info-label {
            color: #8993a1;
            font-size: 11px;
        }

        .info-value {
            font-weight: 700;
            font-size: 14px;
            margin-top: 7px;
            overflow-wrap: anywhere;
        }

        .item-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .list-item {
            padding: 13px 15px;
            border: 1px solid #edf0f4;
            border-radius: 9px;
            font-size: 13px;
        }

        .refresh-button {
            border: 0;
            background: #101827;
            color: white;
            border-radius: 8px;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .notice {
            padding: 15px;
            border-radius: 9px;
            background: #fff8e8;
            border: 1px solid #f2dfb5;
            color: #806126;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 17px;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .page-title { font-size: 23px; }

            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <a href="{{ route('analysis.index') }}" class="back-link">
            ← Kembali ke Analisis
        </a>

        <h1 class="page-title">Hasil Analisis</h1>

        <p class="description">
            Detail permintaan analisis pertandingan dan perkembangan prosesnya.
        </p>

        @php
            $statusLabels = [
                'menunggu_mesin_ai' => 'Menunggu Mesin AI',
                'diproses' => 'Sedang Diproses',
                'selesai' => 'Analisis Selesai',
                'gagal' => 'Analisis Gagal',
            ];

            $statusClasses = [
                'menunggu_mesin_ai' => 'waiting',
                'diproses' => 'processing',
                'selesai' => 'completed',
                'gagal' => 'failed',
            ];

            $progress = $analysis->status === 'selesai' ? 100 : 0;
        @endphp

        <section class="card">
            <div class="status-row">
                <div>
                    <div class="muted">Permintaan Analisis #{{ $analysis->id }}</div>
                    <h2 style="margin:7px 0 0;">
                        {{ $analysis->match->title ?? 'Pertandingan tidak tersedia' }}
                    </h2>
                </div>

                <span class="status {{ $statusClasses[$analysis->status] ?? 'waiting' }}">
                    {{ $statusLabels[$analysis->status] ?? ucfirst(str_replace('_', ' ', $analysis->status)) }}
                </span>
            </div>

            <div style="margin-top:25px;">
                <div class="status-row">
                    <strong style="font-size:13px;">Progres Analisis</strong>

                    @if ($analysis->status === 'selesai')
                        <strong style="font-size:13px;">100%</strong>
                    @elseif ($analysis->status === 'menunggu_mesin_ai')
                        <strong style="font-size:13px;">Belum dimulai</strong>
                    @elseif ($analysis->status === 'gagal')
                        <strong style="font-size:13px;">Terhenti</strong>
                    @else
                        <strong style="font-size:13px;">Sedang berjalan</strong>
                    @endif
                </div>

                <div class="progress-track">
                    <div
                        class="progress-fill {{ $analysis->status === 'diproses' ? 'indeterminate' : '' }}"
                        style="width: {{ $progress }}%;">
                    </div>
                </div>

                @if ($analysis->status === 'menunggu_mesin_ai')
                    <p class="muted">
                        Permintaan sudah tersimpan, tetapi mesin AI belum terhubung.
                        Proses analisis belum dimulai.
                    </p>
                @elseif ($analysis->status === 'diproses')
                    <p class="muted">
                        Sistem sedang memproses analisis. Halaman ini diperbarui
                        otomatis setiap 10 detik.
                    </p>
                @elseif ($analysis->status === 'selesai')
                    <p class="muted">
                        Pemrosesan analisis telah selesai.
                    </p>
                @elseif ($analysis->status === 'gagal')
                    <p class="muted">
                        Proses analisis mengalami kendala. Hasil belum tersedia.
                    </p>
                @endif

                <div style="margin-top:15px;">
                    <button class="refresh-button" onclick="window.location.reload()">
                        ↻ Perbarui Status
                    </button>
                </div>
            </div>

            @if ($analysis->status === 'menunggu_mesin_ai')
                <div class="notice">
                    <strong>Estimasi waktu belum tersedia.</strong>
                    FNARO belum dapat menghitung waktu tunggu karena mesin
                    pemrosesan video belum dijalankan. Kami tidak menampilkan
                    hitungan mundur yang belum berdasarkan data nyata.
                </div>
            @endif
        </section>

        <section class="card">
            <h2>Informasi Permintaan</h2>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Cabang Bela Diri</div>
                    <div class="info-value">
                        {{ ucwords(str_replace('_', ' ', $analysis->match->discipline ?? '-')) }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tingkat Kemampuan</div>
                    <div class="info-value">{{ ucfirst($analysis->skill_level) }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Permintaan</div>
                    <div class="info-value">
                        {{ $analysis->created_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jumlah Peserta Dipilih</div>
                    <div class="info-value">{{ $selectedParticipants->count() }} orang</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jumlah Video Dipilih</div>
                    <div class="info-value">{{ $selectedVideos->count() }} video</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Status Sistem</div>
                    <div class="info-value">
                        {{ $statusLabels[$analysis->status] ?? $analysis->status }}
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Peserta yang Dianalisis</h2>

            <div class="item-list">
                @forelse ($selectedParticipants as $participant)
                    <div class="list-item">
                        <strong>{{ $participant->name }}</strong>
                        <span class="muted">
                            · {{ ucfirst($participant->corner) }}
                        </span>
                    </div>
                @empty
                    <p class="muted">Data peserta tidak ditemukan.</p>
                @endforelse
            </div>
        </section>

        <section class="card">
            <h2>Video yang Dipilih</h2>

            <div class="item-list">
                @forelse ($selectedVideos as $video)
                    <div class="list-item">
                        <strong>{{ $video->original_filename }}</strong>
                        <div class="muted">
                            {{ $video->video_mime ?? 'Format video tidak diketahui' }}
                        </div>
                    </div>
                @empty
                    <p class="muted">Data video tidak ditemukan.</p>
                @endforelse
            </div>
        </section>

        <section class="card">
            <h2>Hasil Penilaian AI</h2>
            <p class="muted">
                Hasil deteksi gerakan, klip teknik, evaluasi aturan,
                footwork, SWOT, dan rekomendasi latihan akan ditampilkan
                di bagian ini setelah mesin AI FNARO terintegrasi dan
                menyelesaikan pemrosesan.
            </p>
        </section>
    </main>
</div>
</body>
</html>
