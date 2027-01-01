<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program & Jadwal Latihan (Coach) - FNARO</title>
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
            gap: 16px;
            flex-wrap: wrap;
        }
        .page-label { color: #818b9a; font-size: 13px; margin-bottom: 7px; }
        .page-title { font-size: 27px; font-weight: 800; margin: 0; }
        .page-description { color: #778293; font-size: 13px; line-height: 1.7; margin-top: 8px; }
        .btn-dark {
            border: none;
            border-radius: 8px;
            background: #101827;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 16px;
            cursor: pointer;
        }
        .btn-dark:hover { background: #1e293b; }
        .btn-outline {
            border: 1px solid #dce1e8;
            border-radius: 8px;
            background: #fff;
            color: #18202d;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 12px;
            cursor: pointer;
        }
        .card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 13px;
            padding: 23px;
            margin-top: 22px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th {
            text-align: left;
            padding: 11px 12px;
            border-bottom: 1px solid #e8ebef;
            color: #7b8796;
            font-size: 12px;
        }
        td { padding: 14px 12px; border-bottom: 1px solid #f1f3f6; vertical-align: middle; }
        .target-badge {
            display: inline-block;
            background: #101827;
            color: #fff;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(16, 24, 39, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 200;
            padding: 16px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: #fff;
            border-radius: 14px;
            width: 100%;
            max-width: 680px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; }
        .input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
        }
        .session-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid #edf0f4;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .tab-btn {
            border: 1px solid #dce1e8;
            background: #fff;
            color: #334155;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .tab-btn.active {
            background: #101827;
            color: #fff;
            border-color: #101827;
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
        .guide-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 18px;
            font-size: 12px;
            color: #334155;
            line-height: 1.6;
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
            .modal-box { padding: 18px 15px; }
            .session-row { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <div class="page-label">JADWAL LATIHAN</div>
                <h1 class="page-title">Program & Jadwal Latihan (Coach)</h1>
                <p class="page-description">Buat program jadwal latihan untuk atlet pilihan atau semua atlet, lalu masukkan sesi latihannya.</p>
            </div>
            <button type="button" class="btn-dark" onclick="openProgramModal()">+ Buat Baru Jadwal</button>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <section class="card">
            <h2 style="margin:0 0 4px;font-size:16px;">Daftar Program Jadwal Latihan</h2>
            <p style="margin:0 0 12px;color:#7b8796;font-size:12px;">Kelola program latihan dan pantau progres ceklis atlet binaan Anda.</p>

            <div class="guide-box">
                <strong>Petunjuk Pengisian Jadwal:</strong><br>
                1. Klik <strong>+ Buat Baru Jadwal</strong> untuk membuat program &amp; memilih atlet target.<br>
                2. Jika sesi latihan masih kosong, klik <strong>Tambah Jadwal Latihan</strong> untuk memasukkan jadwal sesi.<br>
                3. Setelah jadwal terisi, tombol akan berubah menjadi <strong>Edit Jadwal Latihan</strong> dan Anda dapat klik <strong>Lihat</strong> untuk memantau tabel ceklis atlet.
            </div>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Program</th>
                            <th>Catatan</th>
                            <th>Target Atlet</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($programs as $index => $program)
                            @php
                                $totalTasks = $program->sessions->count() * max($program->athletes->count(), 1);
                                $doneTasks = $program->sessions->sum(fn ($s) => $s->completions->where('is_completed', true)->count());
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div style="font-weight:700;">{{ $program->title }}</div>
                                    <div style="font-size:11px;color:#7b8796;margin-top:3px;">
                                        {{ $program->sessions->count() }} sesi latihan ({{ $doneTasks }} selesai)
                                    </div>
                                </td>
                                <td style="color:#64748b;">{{ $program->notes ?: '-' }}</td>
                                <td>
                                    <span class="target-badge">
                                        {{ $program->athletes->count() === $approvedAthletes->count() && $approvedAthletes->count() > 0 ? 'Semua Atlet' : 'Atlet Pilihan' }} ({{ $program->athletes->count() }})
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                        @if ($program->sessions->count() === 0)
                                            <button type="button" class="btn-dark" style="font-size:12px;padding:7px 12px;" onclick="openSessionsModal({{ $program->id }})">
                                                + Tambah Jadwal Latihan
                                            </button>
                                        @else
                                            <button type="button" class="btn-outline" onclick="openSessionsModal({{ $program->id }})">
                                                Edit Jadwal Latihan
                                            </button>
                                        @endif
                                        <button type="button" class="btn-outline" onclick="openDetailModal({{ $program->id }})">
                                            Lihat
                                        </button>
                                        <button type="button" class="btn-outline"
                                            onclick="openProgramModal({{ $program->id }}, @js($program->title), @js($program->notes), @js($program->athletes->pluck('id')))">
                                            Edit Info
                                        </button>
                                        <form action="{{ route('training.program.destroy', $program) }}" method="POST" onsubmit="return confirm('Hapus program jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-outline" style="color:#dc2626;border-color:#fecaca;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;color:#7b8796;padding:24px;">
                                    Belum ada program jadwal latihan. Klik "+ Buat Baru Jadwal" untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

{{-- MODAL BUAT / EDIT PROGRAM --}}
<div id="programModal" class="modal-backdrop">
    <div class="modal-box" style="max-width:520px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 id="programModalTitle" style="margin:0;font-size:17px;">Buat Baru Jadwal</h3>
            <button type="button" onclick="closeModal('programModal')" style="border:none;background:none;font-size:20px;cursor:pointer;">&times;</button>
        </div>

        <form id="programForm" action="{{ route('training.program.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="programMethod" value="POST">

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" id="programTitle" class="input" placeholder="Contoh: Program Latihan Minggu 1" required>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="notes" id="programNotes" rows="3" class="input" placeholder="Catatan umum program latihan..."></textarea>
            </div>

            <div class="form-group">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <label style="margin:0;">Pilih Atlet Binaan</label>
                    <label style="margin:0;font-weight:600;cursor:pointer;">
                        <input type="checkbox" id="selectAllAthletes" onchange="toggleAllAthletes(this)"> Semua Atlet
                    </label>
                </div>
                <div style="border:1px solid #e8ebef;border-radius:8px;padding:10px;max-height:160px;overflow-y:auto;">
                    @forelse ($approvedAthletes as $athlete)
                        <label style="display:flex;align-items:center;gap:8px;padding:5px 0;font-weight:400;cursor:pointer;">
                            <input type="checkbox" name="athlete_ids[]" value="{{ $athlete->id }}" class="athlete-checkbox">
                            <span><strong>{{ $athlete->code }} — {{ $athlete->username ?: $athlete->name }}</strong></span>
                        </label>
                    @empty
                        <p style="margin:0;font-size:12px;color:#7b8796;">Belum ada atlet binaan aktif. Tambahkan di menu Pembinaan.</p>
                    @endforelse
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                <button type="button" class="btn-outline" onclick="closeModal('programModal')">Batal</button>
                <button type="submit" class="btn-dark" id="programSubmitBtn">Buat Jadwal</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT JADWAL LATIHAN (SESI) --}}
@foreach ($programs as $program)
    <div id="sessionsModal-{{ $program->id }}" class="modal-backdrop">
        <div class="modal-box">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <div>
                    <h3 style="margin:0;font-size:17px;">{{ $program->sessions->count() === 0 ? 'Tambah Jadwal Latihan' : 'Edit Jadwal Latihan' }} — {{ $program->title }}</h3>
                    <p style="margin:4px 0 0;font-size:12px;color:#7b8796;">Tambahkan atau ubah sesi latihan untuk semua atlet dalam program ini.</p>
                </div>
                <button type="button" onclick="closeModal('sessionsModal-{{ $program->id }}')" style="border:none;background:none;font-size:20px;cursor:pointer;">&times;</button>
            </div>

            {{-- Form Tambah Sesi --}}
            <form action="{{ route('training.session.store', $program) }}" method="POST" style="background:#f8fafc;border:1px solid #e8ebef;border-radius:10px;padding:14px;margin-bottom:16px;">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px;">Hari</label>
                        <select name="day_name" required>
                            @foreach ($days as $day) <option value="{{ $day }}">{{ $day }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px;">Waktu</label>
                        <select name="time_slot" required>
                            @foreach ($timeSlots as $slot) <option value="{{ $slot }}">{{ $slot }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div style="margin-bottom:10px;">
                    <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px;">Latihannya Apa</label>
                    <input type="text" name="exercise_name" class="input" placeholder="Contoh: Kombinasi Jab-Cross & Pivot 5 Ronde" required>
                </div>
                <div style="margin-bottom:10px;">
                    <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px;">Instruksi</label>
                    <textarea name="instructions" rows="2" class="input" placeholder="Instruksi detail untuk atlet..."></textarea>
                </div>
                <div style="text-align:right;">
                    <button type="submit" class="btn-dark">+ Tambah Latihan</button>
                </div>
            </form>

            {{-- Daftar Sesi --}}
            <h4 style="margin:0 0 10px;font-size:13px;">Daftar Latihan Program ({{ $program->sessions->count() }})</h4>
            @forelse ($program->sessions as $session)
                <div class="session-row">
                    <div>
                        <div style="font-size:13px;font-weight:700;">{{ $session->day_name }} · {{ $session->time_slot }} — {{ $session->exercise_name }}</div>
                        <div style="font-size:11px;color:#7b8796;">{{ $session->instructions ?: 'Tanpa instruksi tambahan' }}</div>
                    </div>
                    <div style="display:flex;gap:6px;align-items:center;">
                        <form action="{{ route('training.session.move', $session) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" class="btn-outline" title="Naik">↑</button>
                        </form>
                        <form action="{{ route('training.session.move', $session) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" class="btn-outline" title="Turun">↓</button>
                        </form>
                        <form action="{{ route('training.session.destroy', $session) }}" method="POST" onsubmit="return confirm('Hapus sesi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-outline" style="color:#dc2626;">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="font-size:12px;color:#7b8796;">Belum ada sesi latihan pada program ini.</p>
            @endforelse
        </div>
    </div>

    {{-- MODAL DETAIL JADWAL (TAB PER ATLET) --}}
    <div id="detailModal-{{ $program->id }}" class="modal-backdrop">
        <div class="modal-box">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <div>
                    <h3 style="margin:0;font-size:17px;">Detail Jadwal — {{ $program->title }}</h3>
                    <p style="margin:4px 0 0;font-size:12px;color:#7b8796;">{{ $program->notes ?: '-' }}</p>
                </div>
                <button type="button" onclick="closeModal('detailModal-{{ $program->id }}')" style="border:none;background:none;font-size:20px;cursor:pointer;">&times;</button>
            </div>

            @if ($program->athletes->isNotEmpty())
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
                    @foreach ($program->athletes as $aIdx => $ath)
                        @php
                            $doneCount = $program->sessions->filter(fn ($s) => $s->isCompletedBy($ath->id))->count();
                        @endphp
                        <button type="button"
                            class="tab-btn {{ $aIdx === 0 ? 'active' : '' }}"
                            onclick="switchAthleteTab({{ $program->id }}, {{ $ath->id }}, this)">
                            {{ $ath->name }} ({{ $doneCount }}/{{ $program->sessions->count() }})
                        </button>
                    @endforeach
                </div>

                @foreach ($program->athletes as $aIdx => $ath)
                    <div class="athlete-tab-pane-{{ $program->id }}" id="tab-{{ $program->id }}-{{ $ath->id }}" style="display:{{ $aIdx === 0 ? 'block' : 'none' }};">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Hari</th>
                                    <th>Latihannya Apa</th>
                                    <th>Waktu</th>
                                    <th>Instruksi</th>
                                    <th>Ceklis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($program->sessions as $sIdx => $session)
                                    @php $done = $session->isCompletedBy($ath->id); @endphp
                                    <tr>
                                        <td>{{ $sIdx + 1 }}</td>
                                        <td>{{ $session->day_name }}</td>
                                        <td><strong>{{ $session->exercise_name }}</strong></td>
                                        <td>{{ $session->time_slot }}</td>
                                        <td style="color:#64748b;">{{ $session->instructions ?: '-' }}</td>
                                        <td>
                                            @if ($done)
                                                <span style="color:#16a34a;font-weight:700;">☑ Selesai</span>
                                            @else
                                                <span style="color:#7b8796;">○ Belum</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" style="text-align:center;color:#7b8796;">Belum ada sesi latihan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @else
                <p style="font-size:13px;color:#7b8796;">Belum ada atlet pada program ini.</p>
            @endif
        </div>
    </div>
@endforeach

<script>
    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function openProgramModal(id = null, title = '', notes = '', athleteIds = []) {
        const form = document.getElementById('programForm');
        const method = document.getElementById('programMethod');
        const modalTitle = document.getElementById('programModalTitle');
        const submitBtn = document.getElementById('programSubmitBtn');

        if (id) {
            modalTitle.textContent = 'Edit Program Jadwal';
            form.action = '/jadwal-latihan/program/' + id;
            method.value = 'PUT';
            submitBtn.textContent = 'Simpan';
        } else {
            modalTitle.textContent = 'Buat Baru Jadwal';
            form.action = '{{ route('training.program.store') }}';
            method.value = 'POST';
            submitBtn.textContent = 'Buat Jadwal';
        }

        document.getElementById('programTitle').value = title;
        document.getElementById('programNotes').value = notes || '';

        const checkboxes = document.querySelectorAll('.athlete-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = athleteIds.includes(parseInt(cb.value, 10));
        });
        document.getElementById('selectAllAthletes').checked = checkboxes.length > 0 && Array.from(checkboxes).every(cb => cb.checked);

        document.getElementById('programModal').classList.add('open');
    }

    function toggleAllAthletes(master) {
        document.querySelectorAll('.athlete-checkbox').forEach(cb => {
            cb.checked = master.checked;
        });
    }

    function openSessionsModal(programId) {
        document.getElementById('sessionsModal-' + programId).classList.add('open');
    }

    function openDetailModal(programId) {
        document.getElementById('detailModal-' + programId).classList.add('open');
    }

    function switchAthleteTab(programId, athleteId, btn) {
        document.querySelectorAll('.athlete-tab-pane-' + programId).forEach(el => el.style.display = 'none');
        document.getElementById('tab-' + programId + '-' + athleteId).style.display = 'block';
        btn.parentElement.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }
</script>
</body>
</html>
