<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Video {{ $athlete->name }} - FNARO</title>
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
        }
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
        .badge-done {
            background: #e8f7ed;
            color: #176b37;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-process {
            background: #fff4e5;
            color: #b7791f;
            padding: 4px 10px;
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
            margin-bottom: 16px;
            line-height: 1.7;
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
        <div class="topbar">
            <div>
                <div class="page-label">ANALISIS ATLET</div>
                <h1 class="page-title">Analisis Video — {{ $athlete->username ?: $athlete->name }}</h1>
                <p class="page-description">ID: {{ $athlete->code }} · Total {{ $analyses->total() }} video</p>
            </div>
            <a href="{{ route('video-analysis.index') }}" class="btn-outline">Kembali ke Daftar Atlet</a>
        </div>

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <section class="card">
            <h2 style="margin:0 0 4px;font-size:16px;">Daftar Video & Hasil Analisis Atlet</h2>
            <p style="margin:0 0 12px;color:#7b8796;font-size:12px;">Pilih "Detail" untuk melihat video, hasil analisis AI, dan memberi komentar.</p>

            <div class="guide-box">
                <strong>Petunjuk Evaluasi Video Atlet:</strong><br>
                1. Video dengan status <strong>proses</strong> sedang dianalisis oleh AI dan tombol <strong>Detail</strong> belum dapat diklik.<br>
                2. Setelah status berubah menjadi <strong>selesai</strong>, klik <strong>Detail</strong> untuk menonton video per ronde, meninjau hasil AI, dan mengirim komentar evaluasi.
            </div>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Pertandingan</th>
                            <th>Lawan</th>
                            <th>Ronde</th>
                            <th>Skor Teknik</th>
                            <th>Kesimpulan Singkat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($analyses as $index => $analysis)
                            @php
                                $scores = $analysis->result_data['scores'] ?? [];
                                $summary = $analysis->result_data['summary']['kesimpulan'] ?? '-';
                                $modeText = $analysis->analysis_mode === '2_orang' ? 'Analisis 2 Orang' : 'Analisis 1 Orang';
                            @endphp
                            <tr>
                                <td>{{ $analyses->firstItem() + $index }}</td>
                                <td><strong>{{ $analysis->title ?? $analysis->match?->title ?? '-' }}</strong></td>
                                <td>{{ $modeText }} ({{ ucfirst($analysis->skill_level) }})</td>
                                <td>{{ count($analysis->selected_video_ids ?? []) }} Ronde</td>
                                <td>{{ $scores['teknik'] ?? '-' }}</td>
                                <td style="max-width:260px;color:#64748b;">
                                    {{ $analysis->status === 'selesai' ? \Illuminate\Support\Str::limit($summary, 65) : 'AI sedang menganalisis video secara menyeluruh...' }}
                                </td>
                                <td>
                                    @if ($analysis->status === 'selesai')
                                        <span class="badge-done">selesai</span>
                                    @else
                                        <span class="badge-process" data-processing-id="{{ $analysis->id }}">proses</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($analysis->status === 'selesai')
                                        <a href="{{ route('video-analysis.show', $analysis->id) }}" class="btn-outline">Detail</a>
                                    @else
                                        <button type="button" class="btn-outline" disabled style="opacity:0.45;cursor:not-allowed;" title="Menunggu analisis AI selesai">Detail</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;color:#7b8796;padding:24px;">
                                    Atlet ini belum memiliki video analisis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px;">
                {{ $analyses->links() }}
            </div>
        </section>
    </main>
</div>

<script>
    (function () {
        const nodes = document.querySelectorAll('[data-processing-id]');
        if (!nodes.length) return;
        const ids = Array.from(nodes).map(el => el.getAttribute('data-processing-id')).join(',');
        const poll = () => {
            fetch(`{{ route('video-analysis.status') }}?ids=${encodeURIComponent(ids)}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.any_completed || Object.values(data.statuses || {}).some(s => s === 'selesai')) {
                    window.location.reload();
                } else {
                    setTimeout(poll, 3000);
                }
            })
            .catch(() => setTimeout(poll, 4000));
        };
        setTimeout(poll, 3000);
    })();
</script>
</body>
</html>
