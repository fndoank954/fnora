<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Latihan Saya - FNARO</title>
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
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .card-header h2 {
            margin: 0 0 4px;
            font-size: 16px;
        }
        .card-header p {
            margin: 0;
            color: #7b8796;
            font-size: 12px;
        }
        .counter-badge {
            background: #101827;
            color: #fff;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .btn-dark {
            border: none;
            border-radius: 8px;
            background: #101827;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 9px 14px;
            cursor: pointer;
        }
        .btn-dark:hover { background: #1e293b; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th {
            text-align: left;
            padding: 11px 12px;
            border-bottom: 1px solid #e8ebef;
            color: #7b8796;
            font-size: 12px;
            font-weight: 700;
        }
        td {
            padding: 13px 12px;
            border-bottom: 1px solid #f1f3f6;
            vertical-align: middle;
        }
        .coach-tag {
            display: inline-block;
            background: #101827;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            margin-top: 4px;
        }
        .program-tag {
            display: inline-block;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            margin-left: 4px;
        }
        .check-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #dce1e8;
            background: #fff;
            color: #475569;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .check-btn.done {
            background: #e8f7ed;
            border-color: #86efac;
            color: #176b37;
        }
        .action-link {
            border: none;
            background: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            padding: 4px 6px;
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
            max-width: 480px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .input, select, textarea {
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
        .table-wrap { width: 100%; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table-wrap table { min-width: 580px; }
        .guide-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #475569;
            margin-top: 16px;
            line-height: 1.7;
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; padding: 20px 16px; }
        }
        @media (max-width: 700px) {
            .card { padding: 18px 15px; }
            .page-title { font-size: 22px; }
            th, td { padding: 10px 8px; font-size: 12px; }
        }
    </style>
</head>
<body>
<div class="app">
    @include('atlet.partials.sidebar')

    <main class="main">
        <div class="page-label">LATIHAN</div>
        <h1 class="page-title">Jadwal Latihan Saya</h1>
        <p class="page-description">Jadwal latihan dari Coach dan jadwal latihan mandiri Anda dipisahkan agar mudah dipantau.</p>

        <div class="guide-box">
            <strong>Petunjuk Jadwal Latihan Atlet:</strong><br>
            1. Pada bagian <strong>Jadwal Latihan dari Coach</strong>, centang kotak ceklis setiap kali Anda menyelesaikan sesi latihan agar progres terpantau oleh Coach.<br>
            2. Pada bagian <strong>Jadwal Latihan Mandiri</strong>, klik <strong>+ Tambah Jadwal Mandiri</strong> untuk membuat jadwal latihan pribadi Anda.<br>
            3. Anda dapat mengedit, menandai selesai, atau menghapus jadwal mandiri kapan saja.
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @php
            $coachDone = $coachSessions->filter(fn ($s) => $s->isCompletedBy($user->id))->count();
            $mandiriDone = $mandiriSessions->filter(fn ($s) => $s->isCompletedBy($user->id))->count();
        @endphp

        {{-- JADWAL DARI COACH --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2>Jadwal Latihan dari Coach</h2>
                    <p>Tugas latihan yang diberikan oleh coach pembimbing Anda. Centang ceklis jika sudah selesai.</p>
                </div>
                <span class="counter-badge">{{ $coachDone }} / {{ $coachSessions->count() }} Selesai</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Latihannya Apa</th>
                            <th>Waktu</th>
                            <th>Instruksi Coach</th>
                            <th>Ceklis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($coachSessions as $index => $session)
                            @php $done = $session->isCompletedBy($user->id); @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $session->day_name }}</strong></td>
                                <td>
                                    <div style="font-weight:700;">{{ $session->exercise_name }}</div>
                                    <div>
                                        <span class="coach-tag">Coach: {{ $session->program->owner->name ?? '-' }}</span>
                                        <span class="program-tag">{{ $session->program->title }}</span>
                                    </div>
                                </td>
                                <td>{{ $session->time_slot }}</td>
                                <td style="color:#64748b;">{{ $session->instructions ?: '-' }}</td>
                                <td>
                                    <form action="{{ route('training.session.toggle', $session) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="check-btn {{ $done ? 'done' : '' }}">
                                            {{ $done ? '☑ Selesai' : '☐ Belum' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;color:#7b8796;padding:24px;">
                                    Belum ada jadwal latihan dari coach.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- JADWAL MANDIRI --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2>Jadwal Latihan Mandiri (Atlet)</h2>
                    <p>Klik Tambah untuk membuat jadwal latihan Anda sendiri.</p>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="counter-badge" style="background:#f1f5f9;color:#334155;">{{ $mandiriDone }} / {{ $mandiriSessions->count() }} Selesai</span>
                    <button type="button" class="btn-dark" onclick="openMandiriModal()">+ Tambah</button>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Latihannya Apa</th>
                            <th>Waktu</th>
                            <th>Catatan</th>
                            <th>Ceklis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mandiriSessions as $index => $session)
                            @php $done = $session->isCompletedBy($user->id); @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $session->day_name }}</strong></td>
                                <td><strong>{{ $session->exercise_name }}</strong></td>
                                <td>{{ $session->time_slot }}</td>
                                <td style="color:#64748b;">{{ $session->instructions ?: '-' }}</td>
                                <td>
                                    <form action="{{ route('training.session.toggle', $session) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="check-btn {{ $done ? 'done' : '' }}">
                                            {{ $done ? '☑ Selesai' : '☐ Belum' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" class="action-link" style="color:#2563eb;"
                                            onclick="openMandiriModal({{ $session->id }}, @js($session->day_name), @js($session->time_slot), @js($session->exercise_name), @js($session->instructions))">
                                            Edit
                                        </button>
                                        <form action="{{ route('training.mandiri.destroy', $session) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-link" style="color:#dc2626;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;color:#7b8796;padding:24px;">
                                    Belum ada jadwal latihan mandiri. Klik + Tambah untuk membuat jadwal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

{{-- MODAL TAMBAH / EDIT MANDIRI --}}
<div id="mandiriModal" class="modal-backdrop">
    <div class="modal-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 id="mandiriModalTitle" style="margin:0;font-size:17px;">Tambah Jadwal Latihan Mandiri</h3>
            <button type="button" onclick="closeMandiriModal()" style="border:none;background:none;font-size:20px;cursor:pointer;">&times;</button>
        </div>

        <form id="mandiriForm" action="{{ route('training.mandiri.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="mandiriMethod" value="POST">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label>Hari</label>
                    <select name="day_name" id="mandiriDay" required>
                        @foreach ($days as $day)
                            <option value="{{ $day }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Waktu</label>
                    <select name="time_slot" id="mandiriTime" required>
                        @foreach ($timeSlots as $slot)
                            <option value="{{ $slot }}">{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Latihannya Apa</label>
                <input type="text" name="exercise_name" id="mandiriExercise" class="input" placeholder="Contoh: lari / shadow boxing" required>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="instructions" id="mandiriNotes" rows="3" class="input" placeholder="Catatan latihan..."></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                <button type="button" onclick="closeMandiriModal()" style="border:1px solid #dce1e8;background:#fff;padding:9px 16px;border-radius:8px;font-weight:700;cursor:pointer;">Batal</button>
                <button type="submit" class="btn-dark">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openMandiriModal(id = null, day = 'Senin', time = 'Pagi', exercise = '', notes = '') {
        const modal = document.getElementById('mandiriModal');
        const form = document.getElementById('mandiriForm');
        const method = document.getElementById('mandiriMethod');
        const title = document.getElementById('mandiriModalTitle');

        if (id) {
            title.textContent = 'Edit Jadwal Latihan Mandiri';
            form.action = '/jadwal-latihan/mandiri/' + id;
            method.value = 'PUT';
        } else {
            title.textContent = 'Tambah Jadwal Latihan Mandiri';
            form.action = '{{ route('training.mandiri.store') }}';
            method.value = 'POST';
        }

        document.getElementById('mandiriDay').value = day;
        document.getElementById('mandiriTime').value = time;
        document.getElementById('mandiriExercise').value = exercise;
        document.getElementById('mandiriNotes').value = notes || '';
        modal.classList.add('open');
    }

    function closeMandiriModal() {
        document.getElementById('mandiriModal').classList.remove('open');
    }
</script>
</body>
</html>
