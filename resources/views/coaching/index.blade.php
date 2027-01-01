<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembinaan Atlet & Coach - FNARO</title>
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
        .page-description {
            color: #778293;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 8px;
        }
        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
            margin-top: 22px;
        }
        .card h2 {
            margin: 0 0 6px;
            font-size: 16px;
        }
        .card-sub {
            color: #7b8796;
            font-size: 12px;
            margin: 0 0 18px;
        }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #334155;
        }
        .input, select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
        }
        .row-inline {
            display: flex;
            gap: 12px;
            align-items: center;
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
            white-space: nowrap;
        }
        .btn-dark:hover { background: #1e293b; }
        .btn-red {
            border: none;
            border-radius: 8px;
            background: #e43a46;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 14px;
            cursor: pointer;
        }
        .btn-green {
            border: none;
            border-radius: 8px;
            background: #16a34a;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 14px;
            cursor: pointer;
        }
        .btn-outline {
            border: 1px solid #dce1e8;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 14px;
            cursor: pointer;
        }
        .relation-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 15px 16px;
            border: 1px solid #edf0f4;
            border-radius: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-approved { background: #e8f7ed; color: #176b37; }
        .badge-pending { background: #fff4e5; color: #b7791f; }
        .badge-rejected { background: #fff0f0; color: #a12626; }
        .alert-success {
            background: #e8f7ed;
            border: 1px solid #b7e4c7;
            color: #176b37;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-top: 18px;
        }
        .alert-error {
            background: #fff0f0;
            border: 1px solid #f5c2c2;
            color: #a12626;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-top: 18px;
        }
        .alert-warning {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
            line-height: 1.5;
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
        .btn-dark:disabled, select:disabled, .input:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .row-inline { flex-direction: column; align-items: stretch; }
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
            .relation-actions { width: 100%; justify-content: flex-start; flex-wrap: wrap; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="page-label">PEMBINAAN</div>
        <h1 class="page-title">Manajemen Pembinaan Atlet & Coach</h1>
        <p class="page-description">Kelola pengajuan, persetujuan bersama, dan pemutusan hubungan pembinaan.</p>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if ($user->role === 'pelatih')
            <div class="card">
                <h2>Batas Kapasitas Atlet Binaan</h2>
                <p class="card-sub">
                    Tentukan batas maksimal atlet yang ingin Anda bina (isi angka 0 atau lebih).
                    Saat ini: <strong>{{ $activeCount }} / {{ $user->max_athletes !== null ? $user->max_athletes : 'Belum diatur' }}</strong> atlet aktif.
                </p>

                <form action="{{ route('coaching.capacity') }}" method="POST">
                    @csrf
                    <label class="form-label">Maksimal Atlet Binaan (0 atau lebih)</label>
                    <div class="row-inline" style="max-width: 460px;">
                        <input type="number" name="max_athletes" min="0" value="{{ old('max_athletes', $user->max_athletes) }}" class="input" placeholder="Contoh: 10" required>
                        <button type="submit" class="btn-dark">Simpan Batas</button>
                    </div>
                    @error('max_athletes') <div style="color:#c62828;font-size:12px;margin-top:6px;">{{ $message }}</div> @enderror
                </form>
            </div>
        @endif

        @php
            $coachNeedsCapacity = $user->role === 'pelatih' && $user->max_athletes === null;
        @endphp

        <div class="card">
            <h2>{{ $user->role === 'pelatih' ? 'Tambah Atlet Binaan' : 'Pilih Coach Pembina' }}</h2>
            <p class="card-sub">
                {{ $user->role === 'pelatih' ? 'Pilih atlet yang ingin Anda bina.' : 'Ajukan coach untuk membina latihan dan analisis video Anda.' }}
            </p>

            @if ($coachNeedsCapacity)
                <div class="alert-warning">
                    <strong>Perhatian:</strong> Harus mengisi dulu batas kapasitasnya pada bagian <strong>Batas Kapasitas Atlet Binaan</strong> di atas sebelum dapat memilih dan mengajukan atlet binaan.
                </div>
            @endif

            <div class="guide-box">
                <strong>Petunjuk Pengajuan {{ $user->role === 'pelatih' ? 'Atlet Binaan' : 'Coach Pembina' }}:</strong><br>
                @if ($user->role === 'pelatih')
                    1. Pastikan Anda sudah mengisi <strong>Batas Kapasitas Atlet Binaan</strong> terlebih dahulu.<br>
                    2. Ketik <strong>ID (contoh: ATL-001)</strong>, username, atau nama atlet pada kolom pencarian, lalu klik tombol <strong>Cari</strong>.<br>
                    3. Hasil pencarian akan muncul pada kotak di bawah, lalu klik <strong>Ajukan Atlet</strong>.
                @else
                    1. Ketik <strong>ID (contoh: CCH-001)</strong>, username, atau nama coach pada kolom pencarian, lalu klik tombol <strong>Cari</strong>.<br>
                    2. Hasil pencarian akan muncul pada kotak di bawah, lalu klik <strong>Ajukan Coach</strong>.<br>
                    3. Tunggu persetujuan dari coach, atau setujui/tolak pengajuan masuk pada daftar di bawah.
                @endif
            </div>

            <div style="margin-bottom: 14px;">
                <label class="form-label">{{ $user->role === 'pelatih' ? 'Cari Atlet (ID atau Nama)' : 'Cari Coach (ID atau Nama)' }}</label>
                <div class="row-inline">
                    <input type="text" id="candidateSearch" class="input" placeholder="Ketik ID (contoh: {{ $user->role === 'pelatih' ? 'ATL-001' : 'CCH-001' }}) atau nama/username..." {{ $coachNeedsCapacity ? 'disabled' : '' }}>
                    <button type="button" id="candidateSearchBtn" class="btn-dark" {{ $coachNeedsCapacity ? 'disabled' : '' }}>Cari</button>
                </div>
                <div id="searchStatusHint" style="font-size:12px;color:#64748b;margin-top:6px;">
                    Masukkan ID atau nama lalu klik <strong>Cari</strong> untuk menampilkan hasil.
                </div>
            </div>

            <form action="{{ route('coaching.store') }}" method="POST">
                @csrf
                <div class="row-inline">
                    <select name="target_id" id="candidateSelect" required {{ $coachNeedsCapacity ? 'disabled' : '' }}>
                        <option value="">{{ $user->role === 'pelatih' ? 'Hasil pencarian atlet akan muncul di sini...' : 'Hasil pencarian coach akan muncul di sini...' }}</option>
                    </select>
                    <button type="submit" id="submitCandidateBtn" class="btn-dark" disabled>
                        {{ $user->role === 'pelatih' ? 'Ajukan Atlet' : 'Ajukan Coach' }}
                    </button>
                </div>
                @error('target_id') <div style="color:#c62828;font-size:12px;margin-top:6px;">{{ $message }}</div> @enderror
            </form>

            @php
                $candidatesPayload = $candidates->map(fn ($c) => [
                    'id' => $c->id,
                    'code' => $c->code,
                    'username' => $c->username ?: $c->name,
                    'name' => $c->name,
                    'search' => strtolower($c->code . ' ' . ($c->username ?? '') . ' ' . $c->name),
                ])->values();
            @endphp
            <script id="candidatesData" type="application/json">@json($candidatesPayload)</script>
        </div>

        <div class="card">
            <h2>Daftar Hubungan Pembinaan</h2>
            <p class="card-sub">Status hubungan pembinaan antara atlet dan coach.</p>

            @forelse ($relations as $relation)
                <div class="relation-item">
                    <div>
                        <span style="font-size:13px;font-weight:700;">
                            Atlet: {{ $relation->athlete?->username ?: ($relation->athlete?->name ?? '-') }}
                            &nbsp;·&nbsp;
                            Coach: {{ $relation->coach?->username ?: ($relation->coach?->name ?? '-') }}
                        </span>
                        &nbsp;
                        @if ($relation->status === 'approved')
                            <span class="badge badge-approved">Approved</span>
                        @elseif ($relation->status === 'pending')
                            <span class="badge badge-pending">Pending</span>
                        @else
                            <span class="badge badge-rejected">Ditolak</span>
                        @endif
                    </div>

                    <div class="relation-actions" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        @if ($relation->status === 'pending' && $relation->initiated_by !== $user->role)
                            <form action="{{ route('coaching.approve', $relation) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-green">Setujui</button>
                            </form>
                            <form action="{{ route('coaching.reject', $relation) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-outline">Tolak</button>
                            </form>
                        @elseif ($relation->status === 'pending' && $relation->initiated_by === $user->role)
                            <form action="{{ route('coaching.destroy', $relation) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan pembinaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-red">Batal</button>
                            </form>
                        @else
                            <form action="{{ route('coaching.destroy', $relation) }}" method="POST" onsubmit="return confirm('{{ $relation->status === 'approved' ? 'Putus hubungan pembinaan ini?' : 'Hapus riwayat pengajuan ini?' }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-red">
                                    {{ $relation->status === 'approved' ? 'Putus Hubungan' : 'Hapus' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p style="font-size:13px;color:#7b8796;margin:0;">Belum ada hubungan pembinaan.</p>
            @endforelse
        </div>
    </main>
</div>

<script>
    const searchInput = document.getElementById('candidateSearch');
    const searchBtn = document.getElementById('candidateSearchBtn');
    const selectEl = document.getElementById('candidateSelect');
    const submitBtn = document.getElementById('submitCandidateBtn');
    const hintEl = document.getElementById('searchStatusHint');
    const rawDataEl = document.getElementById('candidatesData');
    const candidatesList = rawDataEl ? JSON.parse(rawDataEl.textContent || '[]') : [];
    const roleTarget = '{{ $user->role === 'pelatih' ? 'atlet' : 'coach' }}';
    const coachNeedsCapacity = {{ $coachNeedsCapacity ? 'true' : 'false' }};

    function syncSubmitButton() {
        if (!submitBtn || !selectEl) return;
        submitBtn.disabled = coachNeedsCapacity || !selectEl.value;
    }

    function runCandidateSearch() {
        if (!searchInput || !selectEl || coachNeedsCapacity) return;

        const q = searchInput.value.trim().toLowerCase();
        selectEl.innerHTML = '';

        if (!q) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = `Masukkan ID atau nama ${roleTarget} terlebih dahulu...`;
            selectEl.appendChild(opt);
            if (hintEl) hintEl.innerHTML = `Ketik ID atau nama ${roleTarget} lalu klik <strong>Cari</strong>.`;
            syncSubmitButton();
            return;
        }

        const matches = candidatesList.filter(c => c.search.includes(q));

        if (matches.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = `Tidak ditemukan ${roleTarget} untuk "${searchInput.value.trim()}"`;
            selectEl.appendChild(opt);
            if (hintEl) hintEl.innerHTML = `<span style="color:#dc2626;">Tidak ada ${roleTarget} yang cocok dengan "${searchInput.value.trim()}".</span>`;
            syncSubmitButton();
            return;
        }

        if (matches.length > 1) {
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = `Ditemukan ${matches.length} ${roleTarget} — pilih salah satu...`;
            selectEl.appendChild(placeholder);
        }

        matches.forEach((c, idx) => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = `${c.code} — ${c.username}`;
            if (matches.length === 1 && idx === 0) {
                opt.selected = true;
            }
            selectEl.appendChild(opt);
        });

        if (hintEl) {
            hintEl.innerHTML = matches.length === 1
                ? `<span style="color:#16a34a;">Ditemukan 1 ${roleTarget}: <strong>${matches[0].code} — ${matches[0].username}</strong>. Silakan klik Ajukan.</span>`
                : `<span style="color:#16a34a;">Ditemukan ${matches.length} ${roleTarget}. Pilih dari kotak di bawah lalu klik Ajukan.</span>`;
        }

        syncSubmitButton();
    }

    if (searchBtn) {
        searchBtn.addEventListener('click', runCandidateSearch);
    }

    if (searchInput) {
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                runCandidateSearch();
            }
        });
    }

    if (selectEl) {
        selectEl.addEventListener('change', syncSubmitButton);
    }
</script>
</body>
</html>
