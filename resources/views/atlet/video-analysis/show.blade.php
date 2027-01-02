<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Analisis Video - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; font-family: Arial, sans-serif; background: #f5f6f8; color: #18202d; max-width: 100%; overflow-x: hidden; }
        .main { margin-left: 250px; padding: 32px 38px; min-width: 0; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .page-label { color: #818b9a; font-size: 13px; margin-bottom: 7px; }
        .page-title { font-size: 27px; font-weight: 800; margin: 0; }
        .page-description { color: #778293; font-size: 13px; line-height: 1.7; margin-top: 8px; }
        .btn-outline {
            border: 1px solid #dce1e8;
            border-radius: 8px;
            background: #fff;
            color: #18202d;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 14px;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-dark {
            border: none;
            border-radius: 8px;
            background: #101827;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 18px;
            cursor: pointer;
        }
        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
            margin-top: 20px;
        }
        .badge-done {
            background: #e8f7ed;
            color: #176b37;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 20px;
        }
        .metric-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 12px;
            padding: 16px 18px;
        }
        .metric-label { font-size: 12px; color: #7b8796; }
        .metric-val { font-size: 24px; font-weight: 800; margin-top: 8px; }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .clip-card {
            border: 1px solid #e8ebef;
            border-radius: 12px;
            padding: 18px;
            background: #fff;
        }
        .tag-pos {
            display: inline-block;
            background: #101827;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            margin: 8px 0;
        }
        .tag-fix {
            display: inline-block;
            background: #e43a46;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            margin: 8px 0;
        }
        .info-box {
            background: #f8fafc;
            border: 1px solid #edf0f4;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 10px;
            font-size: 12px;
            line-height: 1.6;
        }
        .risk-box {
            background: #fff5f5;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 10px;
            font-size: 12px;
            line-height: 1.6;
        }
        .swot-card {
            border-radius: 12px;
            padding: 16px 18px;
            border: 1px solid #e8ebef;
            font-size: 13px;
            line-height: 1.6;
        }
        .input, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
        }
        .alert-success {
            background: #e8f7ed;
            border: 1px solid #b7e4c7;
            color: #176b37;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-top: 18px;
        }
        .person-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .person-tab-btn {
            border: 1px solid #dce1e8;
            background: #fff;
            color: #334155;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .person-tab-btn.active {
            background: #101827;
            color: #fff;
            border-color: #101827;
        }
        .round-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .round-tab-btn {
            border: 1px solid #dce1e8;
            background: #fff;
            color: #334155;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .round-tab-btn.active {
            background: #101827;
            color: #fff;
            border-color: #101827;
        }
        .round-analysis-box {
            margin-top: 16px;
            border: 1px solid #e8ebef;
            border-radius: 12px;
            padding: 18px;
            background: #fafbfc;
        }
        .round-mini-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin: 12px 0;
        }
        .round-mini-stat {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 8px;
            padding: 10px 12px;
        }
        @media (max-width: 700px) {
            .round-mini-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 1000px) {
            .metrics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
            .metrics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <div class="page-label">HASIL ANALISIS</div>
                <h1 class="page-title">Detail Analisis Video</h1>
                <p class="page-description">Hasil analisis AI, nilai teknik & step, klip gerakan bagus & kurang, serta komentar coach.</p>
            </div>
            @if ($user->role === 'pelatih')
                <a href="{{ route('video-analysis.athlete', $analysis->user_id) }}" class="btn-outline">Kembali ke Daftar</a>
            @else
                <a href="{{ route('video-analysis.index') }}" class="btn-outline">Kembali ke Daftar</a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @php
            $isEphemeral = $isEphemeral ?? false;
            $videos = $analysis->match?->rounds?->flatMap(fn ($r) => $r->videos) ?? collect();
            $firstVideo = $videos->first();
            $scores = $analysis->result_data['scores'] ?? [];
            $summary = $analysis->result_data['summary'] ?? [];
            $poinPositif = $analysis->result_data['poin_positif'] ?? [];
            $perluDiperbaiki = $analysis->result_data['perlu_diperbaiki'] ?? [];
            $swot = $analysis->result_data['swot'] ?? [];
            $opponentData = $analysis->result_data['opponent'] ?? null;
            $isTwoPerson = $analysis->analysis_mode === '2_orang' && is_array($opponentData);
            $rulesContext = $analysis->result_data['rules_context'] ?? null;
            $equipmentContext = $analysis->result_data['equipment_context'] ?? null;
            $roundsAnalysis = $analysis->result_data['rounds_analysis'] ?? [];
            $roundsCollection = $analysis->match?->rounds?->sortBy('round_number')->values() ?? collect();
            $roundsPayload = $roundsCollection->map(function ($round) use ($analysis, $roundsAnalysis, $scores, $isEphemeral) {
                $rVideo = $round->videos->first();
                $rNum = (int) $round->round_number;
                $rData = $roundsAnalysis[$rNum] ?? $roundsAnalysis[(string) $rNum] ?? null;
                $videoUrl = null;
                if ($rVideo) {
                    if (($rVideo->source_type ?? null) === 'link' && !empty($rVideo->video_url)) {
                        $videoUrl = $rVideo->video_url;
                    } elseif (!$isEphemeral && $analysis->match_id && !empty($rVideo->file_path)) {
                        $videoUrl = route('video-analysis.stream', [$analysis->match_id, $rVideo->id]);
                    }
                }
                return [
                    'round_number' => $rNum,
                    'video_url' => $videoUrl,
                    'source_type' => $rVideo->source_type ?? 'file',
                    'video_mime' => $rVideo?->video_mime ?: 'video/mp4',
                    'filename' => $rVideo?->original_filename ?? '-',
                    'analysis' => $rData ?? [
                        'round_number' => $rNum,
                        'scores' => $scores,
                        'kesimpulan' => $analysis->result_data['summary']['kesimpulan'] ?? '-',
                        'ringkasan' => $analysis->result_data['summary']['kesimpulan'] ?? '-',
                        'kelebihan' => $analysis->result_data['summary']['kelebihan'] ?? '-',
                        'kekurangan' => $analysis->result_data['summary']['kekurangan'] ?? '-',
                        'rekomendasi' => $analysis->result_data['summary']['rekomendasi'] ?? '-',
                        'momen_kunci' => [],
                        'opponent' => null,
                    ],
                ];
            })->values();
            $firstVideoUrl = $roundsPayload->first()['video_url'] ?? null;
        @endphp

        @if ($isEphemeral)
            <div id="ephemeralProcessingBox" class="card" style="text-align:center;padding:36px 24px;">
                <div style="font-size:13px;font-weight:700;color:#b7791f;background:#fff4e5;display:inline-block;padding:5px 14px;border-radius:999px;margin-bottom:12px;">
                    Status: Proses Analisis AI...
                </div>
                <h2 style="margin:0 0 8px;font-size:18px;">AI Sedang Menganalisis Video MP4 Anda</h2>
                <p style="margin:0;font-size:13px;color:#64748b;">
                    Mohon tunggu sebentar. Hasil analisis per ronde dan kesimpulan akan langsung muncul tanpa disimpan ke database.
                </p>
            </div>

            <div id="ephemeralNotice" class="info-box" style="display:none;margin-top:16px;background:#eff6ff;border-color:#bfdbfe;color:#1e40af;">
                <strong>Mode Upload MP4 (Sementara):</strong> Video dan hasil analisis ini ditampilkan langsung setelah proses AI selesai dan <strong>tidak disimpan ke database</strong>.
            </div>
        @endif

        <div id="analysisResultContainer" style="{{ $isEphemeral ? 'display:none;' : '' }}">

        {{-- VIDEO PLAYER --}}
        <section class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
                <div>
                    <h2 style="margin:0 0 4px;font-size:18px;">{{ $analysis->title ?? $analysis->match?->title }}</h2>
                    <div style="font-size:12px;color:#64748b;">
                        {{ $analysis->analysis_mode === '2_orang' ? 'Analisis 2 Orang' : 'Analisis 1 Orang' }}
                        ({{ ucfirst($analysis->skill_level) }})
                        · {{ $videos->count() }} Ronde
                        @if ($analysis->martialArt) · {{ $analysis->martialArt->name }} @endif
                        @if ($firstVideoUrl)
                            · <a id="openVideoLink" href="{{ $firstVideoUrl }}" target="_blank" style="color:#101827;font-weight:700;">Buka Link Video</a>
                        @endif
                    </div>
                </div>
                <span class="badge-done">{{ $analysis->status }}</span>
            </div>

            @if ($roundsCollection->isNotEmpty())
                <div class="round-tabs" id="roundTabs">
                    @foreach ($roundsCollection as $idx => $round)
                        <button type="button"
                            class="round-tab-btn {{ $idx === 0 ? 'active' : '' }}"
                            data-round-btn="{{ $round->round_number }}"
                            onclick="selectRound({{ $round->round_number }})">
                            Ronde {{ $round->round_number }}
                        </button>
                    @endforeach
                </div>
            @endif

            @php
                $firstSourceType = $roundsPayload->first()['source_type'] ?? 'file';
            @endphp

            @if ($firstSourceType === 'link' && $firstVideoUrl)
                <div id="linkOnlyBox" class="info-box" style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div style="min-width:0;flex:1;">
                        <strong>Link Video Ronde <span id="linkRoundNum">1</span>:</strong>
                        <div id="linkUrlDisplay" style="word-break:break-all;color:#475569;margin-top:2px;">{{ $firstVideoUrl }}</div>
                        <div style="font-size:11px;color:#64748b;margin-top:4px;">Video sementara telah dihapus permanen setelah analisis AI selesai; hanya link sumber yang disimpan.</div>
                    </div>
                    <a id="linkOpenBtn" href="{{ $firstVideoUrl }}" target="_blank" rel="noopener noreferrer" class="btn-dark" style="text-decoration:none;">Buka Link Video</a>
                </div>
            @elseif ($firstSourceType === 'mp4' && !$firstVideoUrl)
                <div class="info-box" style="margin-bottom:12px;">
                    <strong>Mode Upload MP4:</strong> File video MP4 telah dihapus permanen setelah analisis AI selesai untuk menghemat penyimpanan. Seluruh skor, kesimpulan per ronde, dan catatan evaluasi tetap tersimpan.
                </div>
            @elseif ($firstVideoUrl)
                <video id="mainAnalysisPlayer" controls style="width:100%;max-height:420px;background:#0b0f19;border-radius:10px;">
                    <source src="{{ $firstVideoUrl }}" type="{{ $firstVideo?->video_mime ?: 'video/mp4' }}">
                    Browser Anda tidak mendukung pemutar video HTML5.
                </video>
            @elseif ($isEphemeral)
                <div class="info-box" style="margin-bottom:12px;">
                    Video MP4 lokal sudah selesai diproses AI secara langsung (tidak diunggah ke penyimpanan permanen).
                </div>
            @endif

            <div id="roundAnalysisPanel" class="round-analysis-box" style="{{ $roundsPayload->isEmpty() ? 'display:none;' : '' }}">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                    <h3 id="roundPanelTitle" style="margin:0;font-size:15px;">Analisis AI — Ronde 1</h3>
                    <span id="roundPanelFile" style="font-size:11px;color:#64748b;"></span>
                </div>
                <div id="roundPanelScores" class="round-mini-grid"></div>
                <div id="roundPanelDetails" style="font-size:13px;line-height:1.7;"></div>
                <div id="roundPanelMoments" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;"></div>
            </div>

            @if ($rulesContext || $equipmentContext)
                <div class="info-box" style="margin-top:14px;">
                    @if ($rulesContext)
                        <div><strong>Aturan Cabang:</strong> {{ $rulesContext }}</div>
                    @endif
                    @if ($equipmentContext)
                        <div style="margin-top:4px;"><strong>Perlengkapan:</strong> {{ $equipmentContext }}</div>
                    @endif
                </div>
            @endif
        </section>

        {{-- KOMENTAR & EVALUASI COACH --}}
        @if (!$isEphemeral)
        <section class="card">
            <h2 style="margin:0 0 4px;font-size:16px;">Komentar & Evaluasi Coach</h2>
            <p style="margin:0 0 16px;color:#7b8796;font-size:12px;">
                {{ $user->role === 'pelatih' ? 'Komentar yang Anda kirim otomatis tampil untuk atlet.' : 'Komentar dan arahan dari coach pembimbing Anda akan muncul di sini.' }}
            </p>

            @if ($user->role === 'pelatih')
                <form action="{{ route('video-analysis.comment', $analysis->id) }}" method="POST" style="margin-bottom:18px;">
                    @csrf
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:12px;font-weight:700;margin-bottom:6px;">Kritik & Saran Coach</label>
                        <textarea name="comment" rows="3" placeholder="Tulis evaluasi teknik atau saran untuk atlet binaan..." required></textarea>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                        <div style="width:200px;">
                            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:6px;">Detik Referensi (opsional)</label>
                            <input type="number" step="0.1" min="0" name="reference_seconds" class="input" placeholder="Contoh: 15.5">
                        </div>
                        <button type="submit" class="btn-dark">Kirim Komentar</button>
                    </div>
                </form>
            @endif

            @forelse ($analysis->comments as $c)
                <div style="border:1px solid #edf0f4;border-radius:10px;padding:14px;margin-bottom:10px;background:#fafbfc;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <strong style="font-size:13px;">Coach {{ $c->coach?->name ?? '-' }}</strong>
                        <span style="font-size:11px;color:#7b8796;">{{ $c->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <p style="margin:0;font-size:13px;line-height:1.6;">{{ $c->comment }}</p>
                    @if ($c->reference_seconds !== null)
                        <button type="button" class="btn-outline" style="margin-top:8px;" onclick="seekVideo({{ (float) $c->reference_seconds }})">
                            ▶ Putar Detik {{ $c->reference_seconds }}
                        </button>
                    @endif
                </div>
            @empty
                <p style="margin:0;font-size:13px;color:#7b8796;">Belum ada komentar pada video ini.</p>
            @endforelse
        </section>
        @endif

        @if ($isTwoPerson)
            <div class="person-tabs">
                <button type="button" class="person-tab-btn active" id="tabBtnAthlete" onclick="switchPersonTab('athlete')">
                    Analisis Atlet (Kamu)
                </button>
                <button type="button" class="person-tab-btn" id="tabBtnOpponent" onclick="switchPersonTab('opponent')">
                    Analisis Lawan
                </button>
            </div>
        @endif

        <div id="panelAthlete">
        {{-- 8 METRICS GRID --}}
        <section class="metrics-grid">
            <div class="metric-card"><div class="metric-label">Nilai Teknik</div><div class="metric-val">{{ $scores['teknik'] ?? '-' }}</div></div>
            <div class="metric-card"><div class="metric-label">Nilai Step</div><div class="metric-val">{{ $scores['step'] ?? '-' }}</div></div>
            <div class="metric-card"><div class="metric-label">Nilai Cardio</div><div class="metric-val">{{ $scores['cardio'] ?? '-' }}</div></div>
            <div class="metric-card"><div class="metric-label">Nilai Keseimbangan</div><div class="metric-val">{{ $scores['keseimbangan'] ?? '-' }}</div></div>
            <div class="metric-card"><div class="metric-label">Nilai Kecepatan</div><div class="metric-val">{{ $scores['kecepatan'] ?? '-' }}</div></div>
            <div class="metric-card"><div class="metric-label">Nilai Pertahanan</div><div class="metric-val">{{ $scores['pertahanan'] ?? '-' }}</div></div>
            <div class="metric-card"><div class="metric-label">Jumlah Klip Bagus</div><div class="metric-val">{{ $scores['klip_bagus'] ?? count($poinPositif) }}</div></div>
            <div class="metric-card"><div class="metric-label">Jumlah Klip Kurang</div><div class="metric-val">{{ $scores['klip_kurang'] ?? count($perluDiperbaiki) }}</div></div>
            @if (isset($scores['akurasi_serangan']))
                <div class="metric-card"><div class="metric-label">Akurasi Serangan</div><div class="metric-val">{{ $scores['akurasi_serangan'] }}%</div></div>
                <div class="metric-card"><div class="metric-label">Efektivitas Counter</div><div class="metric-val">{{ $scores['efektivitas_counter'] }}%</div></div>
                <div class="metric-card"><div class="metric-label">Kontrol Jarak</div><div class="metric-val">{{ $scores['kontrol_jarak'] }}</div></div>
                <div class="metric-card"><div class="metric-label">Stabilitas Stamina</div><div class="metric-val">{{ $scores['stabilitas_stamina'] }}</div></div>
            @endif
        </section>

        {{-- DAFTAR RONDE --}}
        <section class="card">
            <h2 style="margin:0 0 14px;font-size:16px;">Daftar Ronde & Hasil Analisis Per Ronde</h2>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                @foreach ($analysis->match?->rounds ?? [] as $round)
                    @php
                        $rVideo = $round->videos->first();
                        $rScore = $roundsAnalysis[$round->round_number]['scores']['teknik']
                            ?? $roundsAnalysis[(string)$round->round_number]['scores']['teknik']
                            ?? ($scores['teknik'] ?? '-');
                    @endphp
                    <div style="border:2px solid #101827;border-radius:10px;padding:12px 16px;min-width:220px;cursor:pointer;"
                         onclick="selectRound({{ (int) $round->round_number }}, true)">
                        <div style="display:flex;justify-content:space-between;font-weight:700;font-size:13px;">
                            <span>Ronde {{ $round->round_number }}</span>
                            <span>Skor: {{ $rScore }}</span>
                        </div>
                        <div style="font-size:11px;color:#7b8796;margin-top:4px;">{{ $rVideo?->original_filename ?? '-' }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- KESIMPULAN & RINGKASAN TAKTIK --}}
        <section class="card">
            <h2 style="margin:0 0 12px;font-size:16px;">Kesimpulan Analisis Video ({{ $videos->count() }} Ronde)</h2>
            <div style="font-size:13px;line-height:1.8;">
                <p style="margin:0 0 6px;"><strong>Kesimpulan:</strong> {{ $summary['kesimpulan'] ?? '-' }}</p>
                <p style="margin:0 0 6px;"><strong>Gerakan Bagus / Kelebihan:</strong> {{ $summary['kelebihan'] ?? '-' }}</p>
                <p style="margin:0 0 6px;"><strong>Gerakan Kurang / Kekurangan:</strong> {{ $summary['kekurangan'] ?? '-' }}</p>
                <p style="margin:0;"><strong>Rekomendasi Latihan:</strong> {{ $summary['rekomendasi'] ?? '-' }}</p>
            </div>
        </section>

        <section class="card">
            <h2 style="margin:0 0 10px;font-size:16px;">Ringkasan Taktik & Evaluasi AI</h2>
            <p style="margin:0;font-size:13px;line-height:1.7;color:#475569;">{{ $summary['ringkasan_taktik'] ?? '-' }}</p>
        </section>

        {{-- POIN POSITIF --}}
        <section style="margin-top:22px;">
            <h2 style="font-size:16px;margin:0 0 12px;">Poin Positif ({{ count($poinPositif) }})</h2>
            <div class="grid-2">
                @foreach ($poinPositif as $item)
                    <div class="clip-card">
                        <div style="font-size:11px;color:#7b8796;font-weight:700;">Ronde {{ $item['round'] ?? 1 }}</div>
                        <div style="font-size:15px;font-weight:800;margin:4px 0;">{{ $item['title'] }}</div>
                        <div style="font-size:12px;color:#334155;font-weight:700;">▷ {{ $item['time_label'] }}</div>
                        <span class="tag-pos">Poin Positif</span>
                        <p style="font-size:13px;line-height:1.6;margin:6px 0 0;">{{ $item['description'] }}</p>

                        <div class="info-box">
                            <strong>Alasan Berhasil:</strong><br>{{ $item['alasan'] ?? '-' }}
                        </div>
                        <div class="info-box" style="background:#f0fdf4;border-color:#bbf7d0;color:#166534;">
                            <strong>Dampak Positif:</strong><br>{{ $item['dampak'] ?? '-' }}
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;">
                            <span style="font-size:12px;color:#64748b;">
                                Nilai Teknik: <strong>{{ $item['nilai_teknik'] ?? '-' }}</strong> · Nilai Step: <strong>{{ $item['nilai_step'] ?? '-' }}</strong>
                            </span>
                            <button type="button" class="btn-outline" onclick="seekVideo({{ (float) ($item['seconds'] ?? 0) }})">
                                ▷ Putar
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- PERLU DIPERBAIKI --}}
        <section style="margin-top:22px;">
            <h2 style="font-size:16px;margin:0 0 12px;">Perlu Diperbaiki ({{ count($perluDiperbaiki) }})</h2>
            <div class="grid-2">
                @foreach ($perluDiperbaiki as $item)
                    <div class="clip-card">
                        <div style="font-size:11px;color:#7b8796;font-weight:700;">Ronde {{ $item['round'] ?? 1 }}</div>
                        <div style="font-size:15px;font-weight:800;margin:4px 0;">{{ $item['title'] }}</div>
                        <div style="font-size:12px;color:#334155;font-weight:700;">▷ {{ $item['time_label'] }}</div>
                        <span class="tag-fix">Perlu Diperbaiki</span>
                        <p style="font-size:13px;line-height:1.6;margin:6px 0 0;">{{ $item['description'] }}</p>

                        <div class="info-box">
                            <strong>Mengapa Perlu Diperbaiki:</strong><br>{{ $item['mengapa'] ?? '-' }}
                        </div>
                        <div class="info-box">
                            <strong>Fokus Latihan:</strong><br>{{ $item['fokus_latihan'] ?? '-' }}
                        </div>
                        <div class="risk-box">
                            <strong>Risiko dari Lawan:</strong> {{ $item['risiko'] ?? '-' }}
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;">
                            <span style="font-size:12px;color:#64748b;">
                                Nilai Teknik: <strong>{{ $item['nilai_teknik'] ?? '-' }}</strong> · Nilai Step: <strong>{{ $item['nilai_step'] ?? '-' }}</strong>
                            </span>
                            <button type="button" class="btn-outline" onclick="seekVideo({{ (float) ($item['seconds'] ?? 0) }})">
                                ↻ Putar Ulang
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ANALISIS SWOT --}}
        <section class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h2 style="margin:0;font-size:16px;">Analisis SWOT — Atlet Anda</h2>
                <span style="font-size:12px;color:#7b8796;">{{ $analysis->result_data['mode_label'] ?? '' }}</span>
            </div>

            <div class="grid-2">
                <div class="swot-card" style="background:#f0fdf4;border-color:#bbf7d0;">
                    <strong style="color:#166534;">Kekuatan (Strengths)</strong>
                    <p style="margin:6px 0 0;">{{ $swot['strengths'] ?? '-' }}</p>
                </div>
                <div class="swot-card" style="background:#fffbeb;border-color:#fde68a;">
                    <strong style="color:#b45309;">Kelemahan (Weaknesses)</strong>
                    <p style="margin:6px 0 0;">{{ $swot['weaknesses'] ?? '-' }}</p>
                </div>
                <div class="swot-card" style="background:#eff6ff;border-color:#bfdbfe;">
                    <strong style="color:#1d4ed8;">Peluang (Opportunities)</strong>
                    <p style="margin:6px 0 0;">{{ $swot['opportunities'] ?? '-' }}</p>
                </div>
                <div class="swot-card" style="background:#fef2f2;border-color:#fecaca;">
                    <strong style="color:#b91c1c;">Ancaman (Threats)</strong>
                    <p style="margin:6px 0 0;">{{ $swot['threats'] ?? '-' }}</p>
                </div>
            </div>
        </section>
        </div>

        @if ($isTwoPerson)
            @php
                $oppScores = $opponentData['scores'] ?? [];
                $oppSummary = $opponentData['summary'] ?? [];
                $oppPos = $opponentData['poin_positif'] ?? [];
                $oppFix = $opponentData['perlu_diperbaiki'] ?? [];
                $oppSwot = $opponentData['swot'] ?? [];
            @endphp
            <div id="panelOpponent" style="display:none;">
                <section class="metrics-grid">
                    <div class="metric-card"><div class="metric-label">Nilai Teknik (Lawan)</div><div class="metric-val">{{ $oppScores['teknik'] ?? '-' }}</div></div>
                    <div class="metric-card"><div class="metric-label">Nilai Step (Lawan)</div><div class="metric-val">{{ $oppScores['step'] ?? '-' }}</div></div>
                    <div class="metric-card"><div class="metric-label">Nilai Cardio (Lawan)</div><div class="metric-val">{{ $oppScores['cardio'] ?? '-' }}</div></div>
                    <div class="metric-card"><div class="metric-label">Nilai Keseimbangan (Lawan)</div><div class="metric-val">{{ $oppScores['keseimbangan'] ?? '-' }}</div></div>
                    <div class="metric-card"><div class="metric-label">Nilai Kecepatan (Lawan)</div><div class="metric-val">{{ $oppScores['kecepatan'] ?? '-' }}</div></div>
                    <div class="metric-card"><div class="metric-label">Nilai Pertahanan (Lawan)</div><div class="metric-val">{{ $oppScores['pertahanan'] ?? '-' }}</div></div>
                    <div class="metric-card"><div class="metric-label">Klip Bagus (Lawan)</div><div class="metric-val">{{ $oppScores['klip_bagus'] ?? count($oppPos) }}</div></div>
                    <div class="metric-card"><div class="metric-label">Klip Kurang (Lawan)</div><div class="metric-val">{{ $oppScores['klip_kurang'] ?? count($oppFix) }}</div></div>
                </section>

                <section class="card">
                    <h2 style="margin:0 0 12px;font-size:16px;">Kesimpulan Analisis Lawan ({{ $videos->count() }} Ronde)</h2>
                    <div style="font-size:13px;line-height:1.8;">
                        <p style="margin:0 0 6px;"><strong>Kesimpulan:</strong> {{ $oppSummary['kesimpulan'] ?? '-' }}</p>
                        <p style="margin:0 0 6px;"><strong>Kelebihan Lawan:</strong> {{ $oppSummary['kelebihan'] ?? '-' }}</p>
                        <p style="margin:0 0 6px;"><strong>Kelemahan Lawan:</strong> {{ $oppSummary['kekurangan'] ?? '-' }}</p>
                        <p style="margin:0;"><strong>Saran Strategi Menghadapi Lawan:</strong> {{ $oppSummary['rekomendasi'] ?? '-' }}</p>
                    </div>
                </section>

                <section class="card">
                    <h2 style="margin:0 0 10px;font-size:16px;">Ringkasan Taktik Lawan</h2>
                    <p style="margin:0;font-size:13px;line-height:1.7;color:#475569;">{{ $oppSummary['ringkasan_taktik'] ?? '-' }}</p>
                </section>

                <section style="margin-top:22px;">
                    <h2 style="font-size:16px;margin:0 0 12px;">Poin Positif Lawan ({{ count($oppPos) }})</h2>
                    <div class="grid-2">
                        @foreach ($oppPos as $item)
                            <div class="clip-card">
                                <div style="font-size:11px;color:#7b8796;font-weight:700;">Ronde {{ $item['round'] ?? 1 }}</div>
                                <div style="font-size:15px;font-weight:800;margin:4px 0;">{{ $item['title'] }}</div>
                                <div style="font-size:12px;color:#334155;font-weight:700;">▷ {{ $item['time_label'] }}</div>
                                <span class="tag-pos">Keunggulan Lawan</span>
                                <p style="font-size:13px;line-height:1.6;margin:6px 0 0;">{{ $item['description'] }}</p>
                                <div class="info-box"><strong>Alasan Berhasil:</strong><br>{{ $item['alasan'] ?? '-' }}</div>
                                <div class="info-box" style="background:#f0fdf4;border-color:#bbf7d0;color:#166534;"><strong>Dampak:</strong><br>{{ $item['dampak'] ?? '-' }}</div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;gap:8px;flex-wrap:wrap;">
                                    <span style="font-size:12px;color:#64748b;">Nilai Teknik: <strong>{{ $item['nilai_teknik'] ?? '-' }}</strong> · Nilai Step: <strong>{{ $item['nilai_step'] ?? '-' }}</strong></span>
                                    <button type="button" class="btn-outline" onclick="seekVideo({{ (float) ($item['seconds'] ?? 0) }})">▷ Putar</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section style="margin-top:22px;">
                    <h2 style="font-size:16px;margin:0 0 12px;">Celah / Kelemahan Lawan ({{ count($oppFix) }})</h2>
                    <div class="grid-2">
                        @foreach ($oppFix as $item)
                            <div class="clip-card">
                                <div style="font-size:11px;color:#7b8796;font-weight:700;">Ronde {{ $item['round'] ?? 1 }}</div>
                                <div style="font-size:15px;font-weight:800;margin:4px 0;">{{ $item['title'] }}</div>
                                <div style="font-size:12px;color:#334155;font-weight:700;">▷ {{ $item['time_label'] }}</div>
                                <span class="tag-fix">Celah Lawan</span>
                                <p style="font-size:13px;line-height:1.6;margin:6px 0 0;">{{ $item['description'] }}</p>
                                <div class="info-box"><strong>Mengapa Lemah:</strong><br>{{ $item['mengapa'] ?? '-' }}</div>
                                <div class="info-box"><strong>Peluang Serangan:</strong><br>{{ $item['fokus_latihan'] ?? '-' }}</div>
                                <div class="risk-box"><strong>Risiko Bagi Lawan:</strong> {{ $item['risiko'] ?? '-' }}</div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;gap:8px;flex-wrap:wrap;">
                                    <span style="font-size:12px;color:#64748b;">Nilai Teknik: <strong>{{ $item['nilai_teknik'] ?? '-' }}</strong> · Nilai Step: <strong>{{ $item['nilai_step'] ?? '-' }}</strong></span>
                                    <button type="button" class="btn-outline" onclick="seekVideo({{ (float) ($item['seconds'] ?? 0) }})">↻ Putar Ulang</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
                        <h2 style="margin:0;font-size:16px;">Analisis SWOT — Lawan</h2>
                        <span style="font-size:12px;color:#7b8796;">Mode 2 Orang</span>
                    </div>
                    <div class="grid-2">
                        <div class="swot-card" style="background:#f0fdf4;border-color:#bbf7d0;"><strong style="color:#166534;">Kekuatan Lawan</strong><p style="margin:6px 0 0;">{{ $oppSwot['strengths'] ?? '-' }}</p></div>
                        <div class="swot-card" style="background:#fffbeb;border-color:#fde68a;"><strong style="color:#b45309;">Kelemahan Lawan</strong><p style="margin:6px 0 0;">{{ $oppSwot['weaknesses'] ?? '-' }}</p></div>
                        <div class="swot-card" style="background:#eff6ff;border-color:#bfdbfe;"><strong style="color:#1d4ed8;">Peluang Lawan</strong><p style="margin:6px 0 0;">{{ $oppSwot['opportunities'] ?? '-' }}</p></div>
                        <div class="swot-card" style="background:#fef2f2;border-color:#fecaca;"><strong style="color:#b91c1c;">Kerentanan Lawan</strong><p style="margin:6px 0 0;">{{ $oppSwot['threats'] ?? '-' }}</p></div>
                    </div>
                </section>
            </div>
        @endif
        </div>
    </main>
</div>

<script>
    @if ($isEphemeral)
    setTimeout(() => {
        const proc = document.getElementById('ephemeralProcessingBox');
        const notice = document.getElementById('ephemeralNotice');
        const res = document.getElementById('analysisResultContainer');
        if (proc) proc.style.display = 'none';
        if (notice) notice.style.display = 'block';
        if (res) res.style.display = 'block';
    }, 2000);
    @endif

    const roundsData = @json($roundsPayload);

    function seekVideo(seconds) {
        const player = document.getElementById('mainAnalysisPlayer');
        if (!player) return;
        player.currentTime = seconds;
        player.play();
        player.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function switchRoundVideo(url) {
        const player = document.getElementById('mainAnalysisPlayer');
        if (!player || !url) return;
        player.src = url;
        player.load();
        player.play();
    }

    function renderRoundPanel(roundItem) {
        const titleEl = document.getElementById('roundPanelTitle');
        const fileEl = document.getElementById('roundPanelFile');
        const scoresEl = document.getElementById('roundPanelScores');
        const detailsEl = document.getElementById('roundPanelDetails');
        const momentsEl = document.getElementById('roundPanelMoments');
        if (!roundItem || !scoresEl || !detailsEl) return;

        const a = roundItem.analysis || {};
        const s = a.scores || {};
        if (titleEl) titleEl.textContent = `Analisis AI — Ronde ${roundItem.round_number}`;
        if (fileEl) fileEl.textContent = roundItem.filename ? `Video: ${roundItem.filename}` : '';

        const stats = [
            ['Teknik', s.teknik ?? '-'],
            ['Step / Footwork', s.step ?? '-'],
            ['Cardio', s.cardio ?? '-'],
            ['Pertahanan', s.pertahanan ?? '-'],
        ];
        if (s.serangan_masuk !== undefined) {
            stats.push(['Serangan Masuk', s.serangan_masuk]);
            stats.push(['Pertahanan Sukses', s.pertahanan_berhasil ?? '-']);
            stats.push(['Kecepatan', s.kecepatan ?? '-']);
            stats.push(['Keseimbangan', s.keseimbangan ?? '-']);
        }

        scoresEl.innerHTML = stats.map(([label, val]) => `
            <div class="round-mini-stat">
                <div style="font-size:11px;color:#64748b;">${label}</div>
                <div style="font-size:18px;font-weight:800;margin-top:4px;">${val}</div>
            </div>
        `).join('');

        let html = `
            <div class="info-box" style="margin-top:0;margin-bottom:10px;background:#eef2ff;border-color:#c7d2fe;color:#1e1b4b;">
                <strong>Kesimpulan Ronde ${roundItem.round_number}:</strong> ${a.kesimpulan ?? a.ringkasan ?? '-'}
            </div>
            <p style="margin:0 0 6px;"><strong>Ringkasan Ronde ${roundItem.round_number}:</strong> ${a.ringkasan ?? '-'}</p>
            <p style="margin:0 0 6px;"><strong>Kelebihan:</strong> ${a.kelebihan ?? '-'}</p>
            <p style="margin:0 0 6px;"><strong>Perlu Diperbaiki:</strong> ${a.kekurangan ?? '-'}</p>
            <p style="margin:0;"><strong>Rekomendasi Latihan:</strong> ${a.rekomendasi ?? '-'}</p>
        `;
        if (a.opponent && a.opponent.ringkasan) {
            html += `<p style="margin:8px 0 0;color:#b91c1c;"><strong>Analisis Lawan Ronde ${roundItem.round_number}:</strong> ${a.opponent.ringkasan} (${a.opponent.peluang_serang ?? ''})</p>`;
        }
        detailsEl.innerHTML = html;

        if (momentsEl) {
            const moments = Array.isArray(a.momen_kunci) ? a.momen_kunci : [];
            momentsEl.innerHTML = moments.map(m => `
                <button type="button" class="btn-outline" onclick="seekVideo(${Number(m.seconds || 0)})" title="${m.detail || ''}">
                    ▶ ${m.label}: ${m.title}
                </button>
            `).join('');
        }
    }

    function selectRound(roundNumber, shouldScroll = false) {
        const item = roundsData.find(r => Number(r.round_number) === Number(roundNumber));
        if (!item) return;

        document.querySelectorAll('[data-round-btn]').forEach(btn => {
            btn.classList.toggle('active', Number(btn.getAttribute('data-round-btn')) === Number(roundNumber));
        });

        const openLink = document.getElementById('openVideoLink');
        if (openLink && item.video_url) {
            openLink.href = item.video_url;
        }

        const linkOpenBtn = document.getElementById('linkOpenBtn');
        const linkUrlDisplay = document.getElementById('linkUrlDisplay');
        const linkRoundNum = document.getElementById('linkRoundNum');
        if (linkOpenBtn && item.video_url) {
            linkOpenBtn.href = item.video_url;
        }
        if (linkUrlDisplay && item.video_url) {
            linkUrlDisplay.textContent = item.video_url;
        }
        if (linkRoundNum) {
            linkRoundNum.textContent = item.round_number;
        }

        if (item.video_url && item.source_type !== 'link') {
            const player = document.getElementById('mainAnalysisPlayer');
            if (player && player.currentSrc !== item.video_url) {
                switchRoundVideo(item.video_url);
            }
        }

        renderRoundPanel(item);

        if (shouldScroll) {
            const player = document.getElementById('mainAnalysisPlayer');
            if (player) player.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    if (roundsData.length > 0) {
        renderRoundPanel(roundsData[0]);
    }

    function switchPersonTab(target) {
        const panelAthlete = document.getElementById('panelAthlete');
        const panelOpponent = document.getElementById('panelOpponent');
        const btnAthlete = document.getElementById('tabBtnAthlete');
        const btnOpponent = document.getElementById('tabBtnOpponent');
        if (!panelAthlete || !panelOpponent) return;

        if (target === 'opponent') {
            panelAthlete.style.display = 'none';
            panelOpponent.style.display = 'block';
            btnAthlete.classList.remove('active');
            btnOpponent.classList.add('active');
        } else {
            panelAthlete.style.display = 'block';
            panelOpponent.style.display = 'none';
            btnAthlete.classList.add('active');
            btnOpponent.classList.remove('active');
        }
    }
</script>
</body>
</html>
