<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pertandingan - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f6f8;
            color: #18202d;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 245px;
            background: #101827;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 25px;
            border-bottom: 1px solid #293346;
            font-size: 21px;
            font-weight: bold;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .nav-link {
            display: block;
            padding: 13px;
            margin-top: 10px;
            color: #bdc7d5;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .nav-link.active {
            background: #263449;
            color: white;
            border-left: 3px solid #e43a46;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
            max-width: 1250px;
        }

        h1 { margin: 0 0 8px; font-size: 27px; }

        .subtitle {
            color: #7c8796;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .section {
            background: white;
            border: 1px solid #e7eaf0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 18px;
        }

        .section h2 {
            margin: 0 0 18px;
            font-size: 17px;
        }

        .field { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            background: white;
            color: #18202d;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid #e9a2a8;
            border-color: #d93443;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .participant, .round-card {
            border: 1px solid #e7eaf0;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 12px;
        }

        .participant-title, .round-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 13px;
        }

        .round-card {
            background: #fafbfc;
        }

        .video-slot {
            background: white;
            border: 1px dashed #cbd3df;
            border-radius: 9px;
            padding: 13px;
            margin-bottom: 10px;
        }

        .video-slot input { border: 0; padding: 7px 0; }

        .hint {
            color: #7c8796;
            font-size: 12px;
            line-height: 1.6;
        }

        .error {
            color: #c62838;
            font-size: 12px;
            margin-top: 7px;
        }
        .app {
    min-height: 100vh;
}


        .alert {
            background: #fff0f0;
            color: #a5212c;
            border-radius: 8px;
            padding: 13px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .submit-button {
            border: 0;
            background: #d93443;
            color: white;
            padding: 14px 22px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .back-button {
            display: inline-block;
            color: #596779;
            text-decoration: none;
            margin-bottom: 18px;
            font-size: 13px;
        }
        .main {
    margin-left: 250px;
    padding: 32px 38px;
}

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 15px;
            }

            .brand { padding-bottom: 12px; }

           .main {
        margin-left: 0;
        padding: 22px 16px;
    }

            .section { padding: 17px; }

            .grid { grid-template-columns: 1fr; }

            h1 { font-size: 23px; }
        }
    </style>
</head>
<body>
<div class="app"> 
 @include('atlet.partials.sidebar')

<main class="main">
    <a href="{{ route('matches.index') }}" class="back-button">
        ← Kembali ke pertandingan
    </a>

    <h1>Buat Pertandingan</h1>
    <p class="subtitle">
        Atur peserta, ronde, dan video pertandingan yang akan dianalisis.
    </p>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali formulir:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matches.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="matchForm">
        @csrf

        <section class="section">
            <h2>01. Informasi pertandingan</h2>

            <div class="field">
                <label>Nama pertandingan</label>
                <input type="text" name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Kejuaraan Pencak Silat Kabupaten"
                    maxlength="150" required>
            </div>

            <div class="grid">
                <div class="field">
                    <label>Cabang bela diri</label>
                    <select name="discipline" required>
                        <option value="pencak_silat">Pencak Silat</option>
                        <option value="muay_thai">Muay Thai</option>
                        <option value="taekwondo">Taekwondo</option>
                        <option value="boxing">Boxing</option>
                        <option value="karate">Karate</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>

                <div class="field">
                    <label>Tanggal pertandingan</label>
                    <input type="date" name="match_date"
                        value="{{ old('match_date') }}">
                </div>
            </div>

            <div class="field">
                <label>Lokasi pertandingan</label>
                <input type="text" name="venue"
                    value="{{ old('venue') }}"
                    placeholder="Contoh: GOR Kabupaten">
            </div>
        </section>

        <section class="section">
            <h2>02. Peserta pertandingan</h2>

            <div class="field">
                <label>Berapa atlet yang ingin dianalisis?</label>
                <select name="participant_count"
                        id="participantCount">
                    <option value="2">2 atlet</option>
                    <option value="3">3 atlet</option>
                    <option value="4">4 atlet</option>
                    <option value="5">5 atlet</option>
                    <option value="6">6 atlet</option>
                </select>
                <p class="hint">
                    Jumlah ini adalah atlet yang menjadi objek analisis,
                    bukan semua orang yang mungkin terlihat di video.
                </p>
            </div>

            <div id="participantsContainer"></div>

            <div class="field">
                <label>Manakah peserta yang merupakan dirimu?</label>
                <select name="owner_participant" id="ownerParticipant" required>
                </select>
                <p class="hint">
                    Pilihan ini digunakan untuk menghubungkan pertandingan
                    dengan akun Atlet yang sedang masuk.
                </p>
            </div>
        </section>

        <section class="section">
            <h2>03. Pengaturan ronde dan video</h2>

            <div class="field">
                <label>Berapa ronde pertandingan?</label>
                <select name="round_count" id="roundCount">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}"
                            {{ $i === 3 ? 'selected' : '' }}>
                            {{ $i }} ronde
                        </option>
                    @endfor
                </select>
                <p class="hint">
                    Setiap ronde dapat memiliki jumlah video yang berbeda.
                </p>
            </div>

            <div id="roundsContainer"></div>
        </section>

        <button type="submit" class="submit-button" id="submitButton">
            Simpan Pertandingan dan Video
        </button>
    </form>
</main>

</div>
<script>
    const participantCount = document.getElementById('participantCount');
    const participantsContainer = document.getElementById('participantsContainer');
    const ownerParticipant = document.getElementById('ownerParticipant');

    const roundCount = document.getElementById('roundCount');
    const roundsContainer = document.getElementById('roundsContainer');

    function renderParticipants() {
        const count = Number(participantCount.value);

        participantsContainer.innerHTML = '';
        ownerParticipant.innerHTML = '';

        for (let i = 1; i <= count; i++) {
            const label = i === 1
                ? 'Atlet 1 - Sudut Merah'
                : i === 2
                    ? 'Atlet 2 - Sudut Biru'
                    : `Atlet ${i}`;

            participantsContainer.insertAdjacentHTML('beforeend', `
                <div class="participant">
                    <div class="participant-title">${label}</div>
                    <div class="field">
                        <label>Nama atlet ${i}</label>
                        <input type="text"
                            name="participants[${i - 1}][name]"
                            placeholder="Masukkan nama atlet ${i}"
                            maxlength="100"
                            required>
                    </div>
                </div>
            `);

            ownerParticipant.insertAdjacentHTML('beforeend', `
                <option value="${i}">${label}</option>
            `);
        }
    }

    function renderRounds() {
        const count = Number(roundCount.value);

        roundsContainer.innerHTML = '';

        for (let i = 1; i <= count; i++) {
            roundsContainer.insertAdjacentHTML('beforeend', `
                <div class="round-card">
                    <div class="round-title">Ronde ${i}</div>

                    <div class="field">
                        <label>Berapa video untuk ronde ${i}?</label>
                        <select
                            class="video-count"
                            data-round="${i - 1}">
                            ${Array.from({length: 10}, (_, index) => `
                                <option value="${index + 1}"
                                    ${index === 0 ? 'selected' : ''}>
                                    ${index + 1} video
                                </option>
                            `).join('')}
                        </select>
                    </div>

                    <div id="videos-${i - 1}"></div>
                </div>
            `);

            renderVideoInputs(i - 1, 1);
        }

        document.querySelectorAll('.video-count').forEach(select => {
            select.addEventListener('change', function () {
                renderVideoInputs(
                    Number(this.dataset.round),
                    Number(this.value)
                );
            });
        });
    }

    function renderVideoInputs(roundIndex, videoCount) {
        const container = document.getElementById(`videos-${roundIndex}`);

        container.innerHTML = '';

        for (let i = 1; i <= videoCount; i++) {
            container.insertAdjacentHTML('beforeend', `
                <div class="video-slot">
                    <label>Video ${i}</label>
                    <input
                        type="file"
                        name="rounds[${roundIndex}][videos][]"
                        accept=".mp4,.mov,.avi,.mkv,video/mp4,video/quicktime"
                        required>
                    <p class="hint">
                        MP4, MOV, AVI, atau MKV. Maksimal 500 MB per video.
                    </p>
                </div>
            `);
        }
    }

    participantCount.addEventListener('change', renderParticipants);
    roundCount.addEventListener('change', renderRounds);

    renderParticipants();
    renderRounds();

    document.getElementById('matchForm').addEventListener('submit', function () {
        const button = document.getElementById('submitButton');
        button.disabled = true;
        button.textContent = 'Sedang menyimpan pertandingan...';
    });
</script>

</body>
</html>
