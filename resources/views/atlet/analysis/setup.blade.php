
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persiapan Analisis - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f6f8;
            color: #18202d;
            font-family: Arial, sans-serif;
        }

        .main {
            margin-left: 250px;
            padding: 32px 38px;
        }

        .page-title {
            font-size: 26px;
            margin: 0 0 8px;
        }

        .muted {
            color: #7b8796;
            font-size: 13px;
            line-height: 1.7;
        }

        .card {
            background: white;
            border: 1px solid #e8ebef;
            border-radius: 12px;
            padding: 23px;
            margin-top: 20px;
        }

        .card h2 {
            font-size: 16px;
            margin: 0 0 17px;
        }

        .video-item, .participant-item {
            border: 1px solid #e6e9ee;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 13px;
        }

        .video-item video {
            width: 100%;
            max-height: 300px;
            background: #111;
            border-radius: 8px;
            margin-top: 12px;
        }

        .choice {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            background: white;
        }

        .submit-button {
            border: none;
            border-radius: 8px;
            background: #e43a46;
            color: white;
            font-size: 14px;
            font-weight: bold;
            padding: 14px 22px;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #c92f3a;
        }

        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 8px;
        }

        .notice {
            background: #fff8e8;
            color: #806126;
            border: 1px solid #f2dfb5;
            padding: 14px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 18px;
        }

        @media(max-width:700px) {
            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .page-title { font-size: 22px; }
        }
    </style>
</head>

<body>

@include('atlet.partials.sidebar')

<main class="main">

    <div class="muted">ANALISIS / PERSIAPAN</div>

    <h1 class="page-title">Persiapan Analisis Pertandingan</h1>

    <p class="muted">
        Pilih video dan atlet yang ingin dianalisis.
        Maksimal dua atlet dapat dipilih dalam satu permintaan.
    </p>

    <div class="card">
        <h2>Informasi Pertandingan</h2>

        <strong>{{ $match->title }}</strong>

        <p class="muted">
            Cabang:
            {{ ucwords(str_replace('_', ' ', $match->discipline)) }}
        </p>

        <p class="muted">
            Jumlah ronde: {{ $match->rounds->count() }}
        </p>
    </div>

    <form method="POST"
          action="{{ route('analysis.store', $match->id) }}"
          id="analysisForm">

        @csrf

        <div class="card">
            <h2>1. Pilih Atlet yang Dianalisis</h2>

            <p class="muted">
                Pilih minimal satu dan maksimal dua peserta.
            </p>

            @forelse ($match->participants as $participant)
                <div class="participant-item">
                    <label class="choice">
                        <input
                            type="checkbox"
                            name="participant_ids[]"
                            value="{{ $participant->id }}"
                            class="participant-checkbox"
                            {{ in_array($participant->id, old('participant_ids', [])) ? 'checked' : '' }}
                        >

                        {{ $participant->name }}

                        ({{ ucfirst($participant->corner) }})
                    </label>
                </div>
            @empty
                <p class="muted">
                    Belum ada peserta pertandingan.
                </p>
            @endforelse

            @error('participant_ids')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="card">
            <h2>2. Pilih Video Pertandingan</h2>

            <p class="muted">
                Pilih video yang ingin dimasukkan dalam permintaan analisis.
            </p>

            @foreach ($match->rounds as $round)

                <h3 style="font-size:14px;margin:20px 0 12px;">
                    {{ $round->name ?: 'Ronde ' . $round->round_number }}
                </h3>

                @foreach ($round->videos as $video)
                    <div class="video-item">

                        <label class="choice">
                            <input
                                type="checkbox"
                                name="video_ids[]"
                                value="{{ $video->id }}"
                                {{ in_array($video->id, old('video_ids', [])) ? 'checked' : '' }}
                            >

                            Video {{ $video->video_order }}:
                            {{ $video->original_filename }}
                        </label>

                        <video controls preload="metadata">
                            <source
                                src="{{ route('analysis.video', [$match->id, $video->id]) }}"
                                type="{{ $video->video_mime }}"
                            >
                            Browser tidak mendukung pemutaran video.
                        </video>

                    </div>
                @endforeach

            @endforeach

            @error('video_ids')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="card">
            <h2>3. Tingkat Kemampuan Atlet</h2>

            <p class="muted">
                Tingkat kemampuan digunakan sebagai konteks evaluasi.
            </p>

            <select name="skill_level" required>
                <option value="">Pilih tingkat kemampuan</option>

                <option value="pemula"
                    {{ old('skill_level') == 'pemula' ? 'selected' : '' }}>
                    Pemula
                </option>

                <option value="menengah"
                    {{ old('skill_level') == 'menengah' ? 'selected' : '' }}>
                    Menengah
                </option>

                <option value="profesional"
                    {{ old('skill_level') == 'profesional' ? 'selected' : '' }}>
                    Profesional
                </option>
            </select>

            @error('skill_level')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="notice">
            <strong>Perhatian:</strong>
            Saat ini FNARO baru menyimpan konfigurasi permintaan analisis.
            Deteksi atlet, pelacakan gerakan, evaluasi teknik, penilaian
            aturan pertandingan, dan analisis SWOT belum dijalankan oleh AI.
        </div>

        <div style="margin-top:22px;display:flex;gap:12px;flex-wrap:wrap;">

            <a href="{{ route('analysis.index') }}"
               style="padding:14px 20px;background:#e7eaf0;color:#374151;text-decoration:none;border-radius:8px;font-size:13px;">
                Kembali
            </a>

            <button type="submit" class="submit-button">
                Mulai Analisis
            </button>

        </div>

    </form>

</main>

<script>
    const participantCheckboxes = document.querySelectorAll(
        '.participant-checkbox'
    );

    participantCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', function () {
            const selected = document.querySelectorAll(
                '.participant-checkbox:checked'
            );

            if (selected.length > 2) {
                this.checked = false;
                alert('Maksimal hanya dua atlet yang dapat dipilih.');
            }
        });
    });

    document.getElementById('analysisForm').addEventListener('submit', function (event) {
        const participants = document.querySelectorAll(
            '.participant-checkbox:checked'
        );

        const videos = document.querySelectorAll(
            'input[name="video_ids[]"]:checked'
        );

        if (participants.length < 1 || participants.length > 2) {
            event.preventDefault();
            alert('Pilih minimal satu dan maksimal dua atlet.');
            return;
        }

        if (videos.length < 1) {
            event.preventDefault();
            alert('Pilih minimal satu video.');
        }
    });
</script>

</body>
</html>
