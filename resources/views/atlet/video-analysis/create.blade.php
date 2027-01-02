<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create & Analisis Video Pertandingan - FNARO</title>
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
            padding: 11px 18px;
            cursor: pointer;
        }
        .btn-dark:hover { background: #1e293b; }
        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
            margin-top: 22px;
        }
        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #334155; }
        .input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
        }
        .round-box {
            border: 1px solid #e8ebef;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            background: #fafbfc;
        }
        .badge-marked {
            display: inline-block;
            background: #e8f7ed;
            color: #176b37;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .guide-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #475569;
            margin-bottom: 18px;
            line-height: 1.7;
        }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(16, 24, 39, 0.65);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 250;
            padding: 16px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: #fff;
            border-radius: 14px;
            width: 100%;
            max-width: 640px;
            max-height: 92vh;
            overflow-y: auto;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.3);
        }
        .stage-wrap {
            position: relative;
            background: #0b0f19;
            border-radius: 10px;
            overflow: hidden;
            margin: 14px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 240px;
        }
        .stage-wrap canvas, .stage-wrap video {
            max-width: 100%;
            max-height: 300px;
            display: block;
        }
        .marker-dot {
            position: absolute;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            color: #fff;
        }
        .marker-kamu { border: 3px solid #10b981; background: rgba(16, 185, 129, 0.25); }
        .marker-lawan { border: 3px solid #ef4444; background: rgba(239, 68, 68, 0.25); }
        .marker-label {
            position: absolute;
            top: -22px;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .grid-2 { grid-template-columns: 1fr; }
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
            .modal-box { padding: 18px 15px; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <div class="page-label">ANALISIS VIDEO</div>
                <h1 class="page-title">Create & Analisis Video Pertandingan</h1>
                <p class="page-description">Isi data pertandingan dan masukan video per ronde (Link Video atau Upload MP4) untuk diproses analisis AI.</p>
            </div>
            <a href="{{ route('video-analysis.index') }}" class="btn-outline">Kembali ke Tabel</a>
        </div>

        @if ($errors->any())
            <div style="background:#fff0f0;border:1px solid #f5c2c2;color:#a12626;padding:12px 16px;border-radius:10px;font-size:13px;margin-top:18px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card">
            <h2 style="margin:0 0 4px;font-size:16px;">Kirim Video Pertandingan untuk Analisis AI</h2>
            <p style="margin:0 0 14px;color:#7b8796;font-size:12px;">Pilih cabang bela diri, kelas tanding, dan jumlah ronde (maksimal 3 ronde). Setiap ronde menerima 1 video untuk dianalisis.</p>

            <div class="guide-box">
                <strong>Petunjuk Pengisian Analisis Video:</strong><br>
                1. Lengkapi data pertandingan, berat badan, dan pilih <strong>Jumlah Ronde</strong> (maksimal <strong>3 ronde</strong>).<br>
                2. Pilih metode <strong>Masukan Video Per Ronde</strong>:
                <ul style="margin:4px 0 4px 18px;padding:0;">
                    <li><strong>Link Video:</strong> Video diambil AI untuk diproses, lalu video dihapus permanen dan <strong>hanya link</strong> serta hasilnya yang disimpan di database (maksimal 10 riwayat).</li>
                    <li><strong>Upload MP4:</strong> Video diproses AI dan hasil analisisnya <strong>masuk tabel</strong>, sedangkan file videonya langsung dihapus permanen agar hemat penyimpanan.</li>
                </ul>
                3. Klik <strong>Mulai Analisis Video</strong> untuk memulai proses AI.
            </div>

            <form action="{{ route('video-analysis.store') }}" method="POST" enctype="multipart/form-data" id="analysisCreateForm">
                @csrf
                <input type="hidden" name="markers_json" id="markersJsonInput" value="[]">

                <div class="grid-2">
                    <div class="form-group">
                        <label>Cabang Bela Diri</label>
                        <select name="martial_art_id" required>
                            <option value="">Pilih cabang bela diri</option>
                            @foreach ($martialArts as $art)
                                <option value="{{ $art->id }}" {{ old('martial_art_id') == $art->id ? 'selected' : '' }}>
                                    {{ $art->name }} ({{ $art->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kelas Tanding</label>
                        <select name="weight_class_id">
                            <option value="">Pilih kelas tanding</option>
                            @foreach ($weightClasses as $wc)
                                <option value="{{ $wc->id }}" {{ old('weight_class_id') == $wc->id ? 'selected' : '' }}>
                                    {{ $wc->name }} ({{ $wc->gender }} · {{ number_format((float)$wc->min_weight, 0) }}-{{ number_format((float)$wc->max_weight, 0) }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Judul Video / Latihan</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="input" placeholder="Contoh: Latihan Sparring atau Kejuaraan Daerah" required>
                    </div>

                    <div class="form-group">
                        <label>Tingkat Pengalaman Atlet</label>
                        <select name="skill_level" required>
                            <option value="pemula" {{ old('skill_level') === 'pemula' ? 'selected' : '' }}>Pemula (Dasar / Baru Berlatih)</option>
                            <option value="menengah" {{ old('skill_level') === 'menengah' ? 'selected' : '' }}>Menengah</option>
                            <option value="profesional" {{ old('skill_level') === 'profesional' ? 'selected' : '' }}>Profesional</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Berat Badan Atlet Saat Tanding (kg)</label>
                        <input type="number" step="0.1" name="athlete_weight" value="{{ old('athlete_weight', '58.5') }}" class="input" placeholder="Contoh: 58.5" required>
                    </div>

                    <div class="form-group">
                        <label>Berat Badan Lawan (kg) — Opsional</label>
                        <input type="number" step="0.1" name="opponent_weight" value="{{ old('opponent_weight') }}" class="input" placeholder="Contoh: 60.0 (kosongkan jika solo)">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pertandingan</label>
                        <input type="date" name="match_date" value="{{ old('match_date', date('Y-m-d')) }}" class="input">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Ronde / Video (Maksimal 3 Ronde)</label>
                        <select name="round_count" id="roundCountSelect" onchange="renderRoundInputs()">
                            @for ($r = 1; $r <= 3; $r++)
                                <option value="{{ $r }}" {{ old('round_count', 1) == $r ? 'selected' : '' }}>
                                    {{ $r }} Ronde ({{ $r }} Video - Analisis & Kesimpulan {{ $r }} Video)
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div style="margin-top:8px;">
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:8px;">Metode Masukan Video</label>
                        <div style="display:flex;gap:12px;flex-wrap:wrap;">
                            <label style="display:flex;align-items:center;gap:8px;padding:10px 14px;border:1px solid #dce1e8;border-radius:10px;cursor:pointer;font-size:13px;font-weight:700;">
                                <input type="radio" name="input_method" value="link" {{ old('input_method', 'link') === 'link' ? 'checked' : '' }} onchange="onInputMethodChange()">
                                <span>🔗 Link Video (Simpan Link ke Database)</span>
                            </label>
                            <label style="display:flex;align-items:center;gap:8px;padding:10px 14px;border:1px solid #dce1e8;border-radius:10px;cursor:pointer;font-size:13px;font-weight:700;">
                                <input type="radio" name="input_method" value="mp4" {{ old('input_method') === 'mp4' ? 'checked' : '' }} onchange="onInputMethodChange()">
                                <span>🎬 Upload MP4 (Hasil Masuk Tabel, File Video Dihapus)</span>
                            </label>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                        <label style="font-size:13px;font-weight:700;">Masukan Video Per Ronde</label>
                        <span id="roundSummaryLabel" style="font-size:12px;color:#7b8796;">1 Video Dianalisis</span>
                    </div>
                    <div id="roundsContainer"></div>
                </div>

                <div style="display:flex;gap:12px;margin-top:22px;align-items:center;flex-wrap:wrap;">
                    <button type="submit" id="startAnalysisBtn" class="btn-dark" disabled style="opacity:0.5;cursor:not-allowed;">Mulai Analisis Video</button>
                    <a href="{{ route('video-analysis.index') }}" class="btn-outline" style="padding:11px 18px;">Batal</a>
                    <span id="startHintText" style="font-size:12px;color:#b45309;font-weight:700;">
                        Tandai posisi atlet (dan lawan jika 2 orang) pada semua ronde terlebih dahulu untuk mengaktifkan tombol ini.
                    </span>
                </div>
            </form>
        </section>
    </main>
</div>

{{-- MODAL PENANDAAN ATLET & LAWAN --}}
<div id="markerModal" class="modal-backdrop">
    <div class="modal-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span id="wizardBadge" style="font-size:11px;font-weight:700;color:#64748b;">Ronde 1 · Langkah 1</span>
            <button type="button" onclick="closeMarkerModal()" style="border:none;background:none;font-size:20px;cursor:pointer;">&times;</button>
        </div>

        <h3 id="wizardTitle" style="margin:0 0 4px;font-size:18px;">Pilih Momen Video</h3>
        <p id="wizardSubtitle" style="margin:0;font-size:12px;color:#64748b;">Geser penanda waktu ke momen saat atlet terlihat jelas di layar.</p>

        {{-- STEP 1: PILIH MOMEN --}}
        <div id="stepMoment">
            <div class="stage-wrap">
                <video id="wizardVideo" muted playsinline></video>
            </div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <button type="button" class="btn-outline" onclick="nudgeVideo(-0.1)">- 0.1 dtk</button>
                <input type="range" id="videoSeekSlider" min="0" max="10" step="0.1" value="0" style="flex:1;" oninput="seekWizardVideo(this.value)">
                <button type="button" class="btn-outline" onclick="nudgeVideo(0.1)">+ 0.1 dtk</button>
            </div>
            <div id="videoTimeLabel" style="text-align:center;font-size:12px;color:#64748b;margin-bottom:14px;">Waktu: 0:00</div>

            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                <span style="font-size:12px;font-weight:700;">Pilih jumlah orang yang ingin dianalisis:</span>
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn-outline" onclick="startMarking('1_orang')">Analisis 1 Orang (Kamu)</button>
                    <button type="button" class="btn-dark" onclick="startMarking('2_orang')">Analisis 2 Orang (Kamu & Lawan)</button>
                </div>
            </div>
        </div>

        {{-- STEP 2 & 3: TANDAI POSISI KAMU / LAWAN --}}
        <div id="stepMark" style="display:none;">
            <div class="stage-wrap" style="cursor:crosshair;" onclick="placeMarker(event)">
                <canvas id="frameCanvas"></canvas>
                <div id="dotKamu" class="marker-dot marker-kamu" style="display:none;">
                    <span class="marker-label" style="background:#10b981;color:#fff;">Kamu</span>
                </div>
                <div id="dotLawan" class="marker-dot marker-lawan" style="display:none;">
                    <span class="marker-label" style="background:#ef4444;color:#fff;">Lawan</span>
                </div>
            </div>

            <div id="descKamuWrap" style="display:none;margin-bottom:14px;">
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:6px;">Deskripsi Ciri Anda (Untuk Memudahkan Analisis)</label>
                <input type="text" id="descKamuInput" class="input" placeholder="Contoh: saya memakai body berwarna merah">
            </div>

            <div id="descLawanWrap" style="display:none;margin-bottom:14px;">
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:6px;">Deskripsi Ciri Lawan (Untuk Memudahkan Analisis)</label>
                <input type="text" id="descLawanInput" class="input" placeholder="Contoh: Lawan memakai pelindung badan biru di sisi kanan">
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;">
                <button type="button" class="btn-outline" onclick="prevWizardStep()">&lt; Sebelumnya</button>
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn-outline" onclick="closeMarkerModal()">Batal</button>
                    <button type="button" class="btn-dark" id="nextMarkBtn" onclick="nextWizardStep()">Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const roundState = {};
    let currentRound = 1;
    let wizardStep = 'moment';
    let currentMode = '1_orang';

    function getInputMethod() {
        const checked = document.querySelector('input[name="input_method"]:checked');
        return checked ? checked.value : 'link';
    }

    function onInputMethodChange() {
        renderRoundInputs();
    }

    function renderRoundInputs() {
        const count = parseInt(document.getElementById('roundCountSelect').value, 10) || 1;
        const method = getInputMethod();
        document.getElementById('roundSummaryLabel').textContent = count + ' Video Dianalisis';
        const container = document.getElementById('roundsContainer');
        container.innerHTML = '';

        for (let i = 1; i <= count; i++) {
            const state = roundState[i] || {};
            const box = document.createElement('div');
            box.className = 'round-box';
            const modeText = state.mode === '2_orang' ? '✓ Atlet & Lawan Ditandai (2 Orang)' : '✓ Atlet Ditandai (1 Orang)';

            if (method === 'link') {
                const savedLink = state.link || '';
                const savedToken = state.tempToken || '';
                box.innerHTML = `
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:8px;flex-wrap:wrap;">
                        <strong style="font-size:13px;">Link Video Ronde ${i}</strong>
                        <span id="badge-round-${i}" class="badge-marked" style="display:${state.marked ? 'inline-block' : 'none'};">${modeText}</span>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                        <input type="url" name="video_links[]" id="video-link-${i}" class="input" style="flex:1;min-width:240px;"
                            placeholder="https://contoh.com/video-ronde-${i}.mp4"
                            value="${savedLink.replace(/"/g, '&quot;')}"
                            required oninput="onLinkChanged(${i}, this.value)">
                        <input type="hidden" name="temp_tokens[]" id="temp-token-${i}" value="${savedToken}">
                        <button type="button" class="btn-dark" id="fetch-btn-${i}" onclick="fetchLinkAndMark(${i})">Analisis Video Ini</button>
                        <button type="button" class="btn-outline" id="mark-btn-${i}" style="display:${state.url ? 'inline-block' : 'none'};" onclick="openMarkerModal(${i})">Ubah Penandaan</button>
                    </div>
                    <div id="file-info-${i}" style="font-size:12px;color:#64748b;margin-top:6px;">
                        ${state.marked ? 'Video sudah ditandai dan siap dianalisis.' : (state.url ? 'Video berhasil diunduh sementara. Silakan tandai atlet.' : 'Masukkan link video lalu klik "Analisis Video Ini" untuk mengunduh & menandai atlet.')}
                    </div>
                `;
            } else {
                box.innerHTML = `
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:8px;flex-wrap:wrap;">
                        <strong style="font-size:13px;">Video MP4 Ronde ${i}</strong>
                        <span id="badge-round-${i}" class="badge-marked" style="display:${state.marked ? 'inline-block' : 'none'};">${modeText}</span>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                        <input type="file" name="videos[]" id="video-input-${i}" accept="video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,video/webm" required onchange="onVideoSelected(${i}, this)" style="max-width:100%;">
                        <button type="button" class="btn-outline" id="mark-btn-${i}" style="display:${state.url ? 'inline-block' : 'none'};" onclick="openMarkerModal(${i})">Ubah Penandaan</button>
                    </div>
                    <div id="file-info-${i}" style="font-size:12px;color:#64748b;margin-top:6px;">${state.file ? 'File terpilih: ' + state.file.name : ''}</div>
                `;
            }

            container.appendChild(box);
        }
        syncStartButton();
    }

    function syncStartButton() {
        const count = parseInt(document.getElementById('roundCountSelect').value, 10) || 1;
        const btn = document.getElementById('startAnalysisBtn');
        const hint = document.getElementById('startHintText');
        if (!btn) return;

        let allMarked = true;
        for (let i = 1; i <= count; i++) {
            if (!roundState[i] || !roundState[i].marked) {
                allMarked = false;
                break;
            }
        }

        btn.disabled = !allMarked;
        btn.style.opacity = allMarked ? '1' : '0.5';
        btn.style.cursor = allMarked ? 'pointer' : 'not-allowed';
        if (hint) {
            hint.style.display = allMarked ? 'none' : 'inline';
        }
    }

    function onLinkChanged(roundNum, val) {
        roundState[roundNum] = roundState[roundNum] || {};
        roundState[roundNum].link = val;
        roundState[roundNum].url = null;
        roundState[roundNum].tempToken = null;
        roundState[roundNum].marked = false;
        const tokenEl = document.getElementById('temp-token-' + roundNum);
        if (tokenEl) tokenEl.value = '';
        const badge = document.getElementById('badge-round-' + roundNum);
        if (badge) badge.style.display = 'none';
        const markBtn = document.getElementById('mark-btn-' + roundNum);
        if (markBtn) markBtn.style.display = 'none';
        const infoEl = document.getElementById('file-info-' + roundNum);
        if (infoEl) {
            infoEl.innerHTML = val.trim()
                ? 'Klik <strong>Analisis Video Ini</strong> untuk mengunduh video sementara dan menandai atlet.'
                : 'Masukkan link video lalu klik "Analisis Video Ini" untuk mengunduh & menandai atlet.';
        }
        syncStartButton();
    }

    function fetchLinkAndMark(roundNum) {
        const inputEl = document.getElementById('video-link-' + roundNum);
        const btn = document.getElementById('fetch-btn-' + roundNum);
        const infoEl = document.getElementById('file-info-' + roundNum);
        const url = inputEl ? inputEl.value.trim() : '';

        if (!url) {
            alert('Masukkan link video terlebih dahulu.');
            return;
        }

        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Mengunduh video...';
        }
        if (infoEl) {
            infoEl.innerHTML = '<span style="color:#b45309;">Sedang mengambil video dari link untuk pratinjau penandaan...</span>';
        }

        const martialArtSelect = document.querySelector('select[name="martial_art_id"]');
        const martialArtId = martialArtSelect ? martialArtSelect.value : null;

        fetch('{{ route('video-analysis.fetch-link') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ url, martial_art_id: martialArtId || null })
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Gagal mengunduh video dari link.');
            }
            return data;
        })
        .then(data => {
            roundState[roundNum] = roundState[roundNum] || {};
            roundState[roundNum].link = url;
            roundState[roundNum].tempToken = data.token;
            roundState[roundNum].url = data.preview_url;

            const tokenEl = document.getElementById('temp-token-' + roundNum);
            if (tokenEl) tokenEl.value = data.token;

            const markBtn = document.getElementById('mark-btn-' + roundNum);
            if (markBtn) markBtn.style.display = 'inline-block';

            if (infoEl) {
                infoEl.innerHTML = '<span style="color:#16a34a;">Video berhasil diunduh sementara. Silakan tandai posisi atlet!</span>';
            }
            openMarkerModal(roundNum);
        })
        .catch(err => {
            if (infoEl) {
                infoEl.innerHTML = `<span style="color:#dc2626;">${err.message}</span>`;
            }
        })
        .finally(() => {
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Analisis Video Ini';
            }
        });
    }

    function onVideoSelected(roundNum, input) {
        const file = input.files[0];
        if (!file) return;
        roundState[roundNum] = roundState[roundNum] || {};
        roundState[roundNum].file = file;
        roundState[roundNum].url = URL.createObjectURL(file);
        document.getElementById('file-info-' + roundNum).textContent = 'File terpilih: ' + file.name;
        document.getElementById('mark-btn-' + roundNum).style.display = 'inline-block';
        openMarkerModal(roundNum);
    }

    function openMarkerModal(roundNum) {
        currentRound = roundNum;
        roundState[roundNum] = roundState[roundNum] || {};
        const state = roundState[roundNum];
        const method = getInputMethod();
        if (method === 'mp4' && !state.url) return;

        const video = document.getElementById('wizardVideo');
        if (!state.url) return;

        document.getElementById('dotKamu').style.display = 'none';
        document.getElementById('dotLawan').style.display = 'none';
        document.getElementById('descKamuInput').value = state.athlete_desc || '';
        document.getElementById('descLawanInput').value = state.opponent_desc || '';

        video.src = state.url;
        video.onloadedmetadata = () => {
            const slider = document.getElementById('videoSeekSlider');
            slider.max = video.duration || 10;
            slider.value = state.moment_time || 0;
            seekWizardVideo(slider.value);
        };

        showWizardStep('moment');
        document.getElementById('markerModal').classList.add('open');
    }

    function closeMarkerModal() {
        document.getElementById('markerModal').classList.remove('open');
    }

    function seekWizardVideo(val) {
        const video = document.getElementById('wizardVideo');
        const t = parseFloat(val) || 0;
        video.currentTime = t;
        const mins = Math.floor(t / 60);
        const secs = Math.floor(t % 60).toString().padStart(2, '0');
        document.getElementById('videoTimeLabel').textContent = `Waktu: ${mins}:${secs}`;
    }

    function nudgeVideo(delta) {
        const slider = document.getElementById('videoSeekSlider');
        const next = Math.max(0, Math.min(parseFloat(slider.max), (parseFloat(slider.value) || 0) + delta));
        slider.value = next.toFixed(1);
        seekWizardVideo(slider.value);
    }

    function startMarking(mode) {
        currentMode = mode;
        const video = document.getElementById('wizardVideo');
        const canvas = document.getElementById('frameCanvas');
        canvas.width = video.videoWidth || 480;
        canvas.height = video.videoHeight || 270;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

        roundState[currentRound].moment_time = parseFloat(video.currentTime.toFixed(1));
        roundState[currentRound].mode = mode;

        showWizardStep('mark_kamu');
    }

    function showWizardStep(step) {
        wizardStep = step;
        document.getElementById('stepMoment').style.display = step === 'moment' ? 'block' : 'none';
        document.getElementById('stepMark').style.display = step === 'moment' ? 'none' : 'block';

        const descKamu = document.getElementById('descKamuWrap');
        const descLawan = document.getElementById('descLawanWrap');
        const nextBtn = document.getElementById('nextMarkBtn');

        descKamu.style.display = 'none';
        descLawan.style.display = 'none';

        if (step === 'moment') {
            document.getElementById('wizardBadge').textContent = `Ronde ${currentRound} · Langkah 1`;
            document.getElementById('wizardTitle').textContent = 'Pilih Momen Video';
            document.getElementById('wizardSubtitle').textContent = 'Geser penanda waktu ke momen saat atlet terlihat jelas di layar.';
        } else if (step === 'mark_kamu') {
            document.getElementById('wizardBadge').textContent = `Ronde ${currentRound} · Atlet`;
            document.getElementById('wizardTitle').textContent = 'Tandai Posisi Anda';
            document.getElementById('wizardSubtitle').textContent = 'Klik pada tubuh Anda di gambar.';
            nextBtn.textContent = 'Lanjutkan';
        } else if (step === 'confirm_kamu') {
            document.getElementById('wizardBadge').textContent = `Ronde ${currentRound} · Konfirmasi`;
            document.getElementById('wizardTitle').textContent = 'Konfirmasi Posisi Anda';
            document.getElementById('wizardSubtitle').textContent = 'Pastikan penanda sudah berada di tubuh Anda, bukan lawan.';
            descKamu.style.display = 'block';
            nextBtn.textContent = currentMode === '2_orang' ? '✓ Ya, Lanjut Pilih Lawan' : '✓ Ya, Siap Analisis';
        } else if (step === 'mark_lawan') {
            document.getElementById('wizardBadge').textContent = `Ronde ${currentRound} · Lawan`;
            document.getElementById('wizardTitle').textContent = 'Tandai Posisi Lawan';
            document.getElementById('wizardSubtitle').textContent = 'Klik pada tubuh lawan Anda di gambar.';
            nextBtn.textContent = 'Lanjutkan';
        } else if (step === 'confirm_lawan') {
            document.getElementById('wizardBadge').textContent = `Ronde ${currentRound} · Konfirmasi`;
            document.getElementById('wizardTitle').textContent = 'Konfirmasi Posisi Lawan';
            document.getElementById('wizardSubtitle').textContent = 'Pastikan penanda sudah berada tepat di posisi lawan Anda.';
            descLawan.style.display = 'block';
            nextBtn.textContent = '✓ Ya, Siap Analisis';
        }
    }

    function placeMarker(e) {
        if (wizardStep !== 'mark_kamu' && wizardStep !== 'mark_lawan') return;
        const rect = e.currentTarget.getBoundingClientRect();
        const x = (((e.clientX - rect.left) / rect.width) * 100).toFixed(1);
        const y = (((e.clientY - rect.top) / rect.height) * 100).toFixed(1);

        if (wizardStep === 'mark_kamu') {
            roundState[currentRound].athlete_x = x;
            roundState[currentRound].athlete_y = y;
            const dot = document.getElementById('dotKamu');
            dot.style.left = x + '%';
            dot.style.top = y + '%';
            dot.style.display = 'flex';
        } else {
            roundState[currentRound].opponent_x = x;
            roundState[currentRound].opponent_y = y;
            const dot = document.getElementById('dotLawan');
            dot.style.left = x + '%';
            dot.style.top = y + '%';
            dot.style.display = 'flex';
        }
    }

    function prevWizardStep() {
        if (wizardStep === 'mark_kamu') showWizardStep('moment');
        else if (wizardStep === 'confirm_kamu') showWizardStep('mark_kamu');
        else if (wizardStep === 'mark_lawan') showWizardStep('confirm_kamu');
        else if (wizardStep === 'confirm_lawan') showWizardStep('mark_lawan');
    }

    function nextWizardStep() {
        if (wizardStep === 'mark_kamu') {
            if (!roundState[currentRound].athlete_x || !roundState[currentRound].athlete_y) {
                alert('Klik pada tubuh Anda di gambar terlebih dahulu untuk menandai posisi Anda.');
                return;
            }
            showWizardStep('confirm_kamu');
        } else if (wizardStep === 'confirm_kamu') {
            roundState[currentRound].athlete_desc = document.getElementById('descKamuInput').value;
            if (currentMode === '2_orang') {
                showWizardStep('mark_lawan');
            } else {
                finishRoundMarking();
            }
        } else if (wizardStep === 'mark_lawan') {
            if (!roundState[currentRound].opponent_x || !roundState[currentRound].opponent_y) {
                alert('Klik pada tubuh lawan di gambar terlebih dahulu untuk menandai posisi lawan.');
                return;
            }
            showWizardStep('confirm_lawan');
        } else if (wizardStep === 'confirm_lawan') {
            roundState[currentRound].opponent_desc = document.getElementById('descLawanInput').value;
            finishRoundMarking();
        }
    }

    function finishRoundMarking() {
        roundState[currentRound].marked = true;
        const badge = document.getElementById('badge-round-' + currentRound);
        badge.textContent = roundState[currentRound].mode === '2_orang'
            ? '✓ Atlet & Lawan Ditandai (2 Orang)'
            : '✓ Atlet Ditandai (1 Orang)';
        badge.style.display = 'inline-block';

        const payload = Object.keys(roundState)
            .filter(k => roundState[k] && roundState[k].marked)
            .map(k => ({
                round: parseInt(k, 10),
                moment_time: roundState[k].moment_time || 0,
                mode: roundState[k].mode || '1_orang',
                athlete_x: roundState[k].athlete_x,
                athlete_y: roundState[k].athlete_y,
                athlete_desc: roundState[k].athlete_desc || '',
                opponent_x: roundState[k].opponent_x || null,
                opponent_y: roundState[k].opponent_y || null,
                opponent_desc: roundState[k].opponent_desc || '',
            }));
        document.getElementById('markersJsonInput').value = JSON.stringify(payload);
        closeMarkerModal();
        syncStartButton();
    }

    renderRoundInputs();
</script>
</body>
</html>
