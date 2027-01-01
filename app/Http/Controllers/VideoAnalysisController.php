<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessVideoAnalysisJob;
use App\Models\AnalysisComment;
use App\Models\CoachingRelation;
use App\Models\MartialArt;
use App\Models\MartialArtsMatch;
use App\Models\MatchAnalysis;
use App\Models\MatchParticipant;
use App\Models\MatchRound;
use App\Models\MatchVideo;
use App\Models\User;
use App\Models\WeightClass;
use App\Services\VideoAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VideoAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'pelatih') {
            $athletes = CoachingRelation::with(['athlete' => function ($q) {
                $q->withCount('analyses');
            }])
                ->where('coach_id', $user->id)
                ->where('status', 'approved')
                ->get()
                ->pluck('athlete')
                ->filter()
                ->values();

            return view('coach.athletes.index', compact('athletes'));
        }

        $analyses = MatchAnalysis::with(['martialArt', 'weightClass', 'match.rounds.videos'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('atlet.video-analysis.index', compact('analyses'));
    }

    public function athleteVideos(Request $request, User $athlete)
    {
        $coach = $request->user();
        abort_if($coach->role !== 'pelatih', 403);

        $isApproved = CoachingRelation::where('coach_id', $coach->id)
            ->where('athlete_id', $athlete->id)
            ->where('status', 'approved')
            ->exists();

        abort_unless($isApproved, 403, 'Anda bukan coach pembina aktif dari atlet ini.');

        $analyses = MatchAnalysis::with(['martialArt', 'weightClass', 'match.rounds.videos'])
            ->where('user_id', $athlete->id)
            ->latest()
            ->paginate(10);

        return view('coach.athletes.videos', compact('athlete', 'analyses'));
    }

    public function create(Request $request)
    {
        abort_if($request->user()->role !== 'atlet', 403);

        $martialArts = MartialArt::where('is_active', true)->orderBy('name')->get();
        $weightClasses = WeightClass::where('is_active', true)->orderBy('name')->get();

        return view('atlet.video-analysis.create', compact('martialArts', 'weightClasses'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_if($user->role !== 'atlet', 403);

        $validated = $request->validate([
            'martial_art_id' => ['required', 'integer', 'exists:martial_arts,id'],
            'weight_class_id' => ['nullable', 'integer', 'exists:weight_classes,id'],
            'title' => ['required', 'string', 'max:150'],
            'skill_level' => ['required', 'in:pemula,menengah,profesional'],
            'athlete_weight' => ['required', 'numeric', 'min:20', 'max:300'],
            'opponent_weight' => ['nullable', 'numeric', 'min:20', 'max:300'],
            'match_date' => ['nullable', 'date'],
            'round_count' => ['required', 'integer', 'min:1', 'max:12'],
            'videos' => ['required', 'array', 'min:1', 'max:12'],
            'videos.*' => ['required', 'file', 'mimes:mp4,mov,avi,mkv,webm', 'max:512000'],
            'markers_json' => ['nullable', 'string'],
        ], [
            'martial_art_id.required' => 'Pilih cabang bela diri.',
            'title.required' => 'Judul video / latihan wajib diisi.',
            'athlete_weight.required' => 'Berat badan atlet wajib diisi.',
            'videos.required' => 'Unggah minimal 1 video ronde.',
            'videos.*.mimes' => 'Format video harus MP4, MOV, AVI, MKV, atau WEBM.',
        ]);

        $martialArt = MartialArt::findOrFail($validated['martial_art_id']);
        $markers = json_decode($validated['markers_json'] ?? '[]', true);
        if (!is_array($markers)) {
            $markers = [];
        }

        $firstMode = $markers[0]['mode'] ?? '1_orang';
        $analysisMode = in_array($firstMode, ['1_orang', '2_orang'], true) ? $firstMode : '1_orang';

        $analysis = DB::transaction(function () use ($request, $user, $validated, $martialArt, $markers, $analysisMode) {
            $disciplineSlug = match (strtolower($martialArt->code)) {
                'slt' => 'pencak_silat',
                'mt' => 'muay_thai',
                'tkd' => 'taekwondo',
                'box' => 'boxing',
                default => 'other',
            };

            $match = MartialArtsMatch::create([
                'owner_id' => $user->id,
                'title' => trim($validated['title']),
                'discipline' => $disciplineSlug,
                'match_date' => $validated['match_date'] ?? now()->toDateString(),
                'status' => 'proses',
            ]);

            $selfParticipant = MatchParticipant::create([
                'match_id' => $match->id,
                'user_id' => $user->id,
                'participant_number' => 1,
                'corner' => 'red',
                'name' => $user->name,
                'is_owner' => true,
            ]);

            $participantIds = [$selfParticipant->id];

            if ($analysisMode === '2_orang') {
                $opponent = MatchParticipant::create([
                    'match_id' => $match->id,
                    'user_id' => null,
                    'participant_number' => 2,
                    'corner' => 'blue',
                    'name' => 'Lawan',
                    'is_owner' => false,
                ]);
                $participantIds[] = $opponent->id;
            }

            $videoIds = [];
            $roundFiles = $request->file('videos', []);

            foreach (array_values($roundFiles) as $idx => $file) {
                $roundNumber = $idx + 1;
                $round = MatchRound::create([
                    'match_id' => $match->id,
                    'round_number' => $roundNumber,
                    'name' => 'Ronde ' . $roundNumber,
                    'status' => 'uploaded',
                ]);

                $storedPath = $file->store('match-videos/' . $match->id, 'local');

                $video = MatchVideo::create([
                    'match_round_id' => $round->id,
                    'video_order' => 1,
                    'file_path' => $storedPath,
                    'disk' => 'local',
                    'original_filename' => $file->getClientOriginalName(),
                    'video_mime' => $file->getClientMimeType(),
                    'video_size' => $file->getSize(),
                    'status' => 'uploaded',
                ]);

                $videoIds[] = $video->id;
            }

            return MatchAnalysis::create([
                'match_id' => $match->id,
                'user_id' => $user->id,
                'title' => trim($validated['title']),
                'martial_art_id' => $validated['martial_art_id'],
                'weight_class_id' => $validated['weight_class_id'] ?? null,
                'athlete_weight' => $validated['athlete_weight'],
                'opponent_weight' => $validated['opponent_weight'] ?? null,
                'match_date' => $validated['match_date'] ?? null,
                'selected_participant_ids' => $participantIds,
                'selected_video_ids' => $videoIds,
                'round_markers' => $markers,
                'skill_level' => $validated['skill_level'],
                'analysis_mode' => $analysisMode,
                'status' => 'proses',
                'result_data' => null,
            ]);
        });

        ProcessVideoAnalysisJob::dispatch($analysis->id)->delay(now()->addSeconds(3));

        return redirect()
            ->route('video-analysis.index')
            ->with('success', 'Video berhasil diunggah! AI sedang menganalisis video Anda secara menyeluruh (Status: Proses).');
    }

    public function checkStatus(Request $request, VideoAnalysisService $service)
    {
        $user = $request->user();
        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->values();

        if ($ids->isEmpty()) {
            return response()->json(['statuses' => [], 'any_completed' => false]);
        }

        $analyses = MatchAnalysis::whereIn('id', $ids)->get();
        $statuses = [];
        $anyCompleted = false;

        foreach ($analyses as $analysis) {
            if ($user->role === 'atlet' && $analysis->user_id !== $user->id) {
                continue;
            }

            if ($user->role === 'pelatih') {
                $isApproved = CoachingRelation::where('coach_id', $user->id)
                    ->where('athlete_id', $analysis->user_id)
                    ->where('status', 'approved')
                    ->exists();
                if (!$isApproved) {
                    continue;
                }
            }

            if ($analysis->status !== 'selesai' && $analysis->created_at && $analysis->created_at->lte(now()->subSeconds(3))) {
                $service->process($analysis);
                $analysis->refresh();
                if ($analysis->status === 'selesai') {
                    $anyCompleted = true;
                }
            }

            $statuses[$analysis->id] = $analysis->status;
        }

        return response()->json([
            'statuses' => $statuses,
            'any_completed' => $anyCompleted,
        ]);
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();

        $analysis = MatchAnalysis::with([
            'user',
            'martialArt',
            'weightClass',
            'match.rounds.videos',
            'comments.coach',
        ])->findOrFail($id);

        if ($user->role === 'atlet') {
            abort_unless($analysis->user_id === $user->id, 403);
        } elseif ($user->role === 'pelatih') {
            $isApproved = CoachingRelation::where('coach_id', $user->id)
                ->where('athlete_id', $analysis->user_id)
                ->where('status', 'approved')
                ->exists();
            abort_unless($isApproved, 403);
        } else {
            abort(403);
        }

        if ($analysis->status !== 'selesai') {
            $redirectRoute = $user->role === 'pelatih'
                ? route('video-analysis.athlete', $analysis->user_id)
                : route('video-analysis.index');

            return redirect($redirectRoute)
                ->with('error', 'Analisis AI masih dalam proses. Tombol Detail baru dapat dibuka setelah analisis selesai.');
        }

        return view('atlet.video-analysis.show', compact('analysis', 'user'));
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        abort_if($user->role !== 'atlet', 403);

        $analysis = MatchAnalysis::where('user_id', $user->id)->findOrFail($id);
        $analysis->delete();

        return redirect()
            ->route('video-analysis.index')
            ->with('success', 'Data analisis video berhasil dihapus.');
    }

    public function storeComment(Request $request, int $id)
    {
        $coach = $request->user();
        abort_if($coach->role !== 'pelatih', 403);

        $analysis = MatchAnalysis::findOrFail($id);

        $isApproved = CoachingRelation::where('coach_id', $coach->id)
            ->where('athlete_id', $analysis->user_id)
            ->where('status', 'approved')
            ->exists();
        abort_unless($isApproved, 403);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'reference_seconds' => ['nullable', 'numeric', 'min:0'],
        ], [
            'comment.required' => 'Komentar evaluasi wajib diisi.',
        ]);

        AnalysisComment::create([
            'match_analysis_id' => $analysis->id,
            'coach_id' => $coach->id,
            'comment' => trim($validated['comment']),
            'reference_seconds' => $validated['reference_seconds'] ?? null,
        ]);

        return back()->with('success', 'Komentar evaluasi coach berhasil dikirim.');
    }

    public function updateComment(Request $request, AnalysisComment $comment)
    {
        $coach = $request->user();
        abort_unless($coach->role === 'pelatih' && $comment->coach_id === $coach->id, 403);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'reference_seconds' => ['nullable', 'numeric', 'min:0'],
        ]);

        $comment->update([
            'comment' => trim($validated['comment']),
            'reference_seconds' => $validated['reference_seconds'] ?? null,
        ]);

        return back()->with('success', 'Komentar evaluasi coach berhasil diperbarui.');
    }

    public function streamVideo(Request $request, int $matchId, int $videoId)
    {
        $user = $request->user();
        $match = MartialArtsMatch::findOrFail($matchId);

        if ($user->role === 'atlet') {
            abort_unless($match->owner_id === $user->id, 403);
        } elseif ($user->role === 'pelatih') {
            $isApproved = CoachingRelation::where('coach_id', $user->id)
                ->where('athlete_id', $match->owner_id)
                ->where('status', 'approved')
                ->exists();
            abort_unless($isApproved, 403);
        } else {
            abort(403);
        }

        $video = $match->rounds()
            ->with('videos')
            ->get()
            ->flatMap(fn ($round) => $round->videos)
            ->firstWhere('id', $videoId);

        abort_if(!$video, 404);

        $disk = Storage::disk($video->disk);
        abort_unless($disk->exists($video->file_path), 404);

        $stream = $disk->readStream($video->file_path);
        abort_if(!is_resource($stream), 404);

        return response()->stream(
            function () use ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
            },
            200,
            [
                'Content-Type' => $video->video_mime ?: 'video/mp4',
                'Content-Disposition' => 'inline; filename="' . addslashes($video->original_filename) . '"',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    public function generateAnalysisPayload(string $disciplineSlug, string $disciplineName, string $skillLevel, string $mode, int $roundsCount): array
    {
        return $this->buildAnalysisPayload($disciplineSlug, $disciplineName, $skillLevel, $mode, $roundsCount);
    }

    private function buildAnalysisPayload(string $disciplineSlug, string $disciplineName, string $skillLevel, string $mode, int $roundsCount): array
    {
        $profile = $this->getDisciplineProfile($disciplineSlug, $disciplineName, $skillLevel);

        $payload = [
            'discipline_slug' => $disciplineSlug,
            'discipline_name' => $disciplineName,
            'rules_context' => $profile['rules_context'],
            'equipment_context' => $profile['equipment_context'],
            'scores' => $profile['athlete']['scores'],
            'summary' => $profile['athlete']['summary'],
            'poin_positif' => $profile['athlete']['poin_positif'],
            'perlu_diperbaiki' => $profile['athlete']['perlu_diperbaiki'],
            'swot' => $profile['athlete']['swot'],
            'mode_label' => $mode === '2_orang' ? 'Mode 2 Orang (Atlet & Lawan)' : 'Mode 1 Orang (Atlet Saja)',
            'rounds_count' => $roundsCount,
            'opponent' => null,
        ];

        if ($mode === '2_orang') {
            $payload['opponent'] = $profile['opponent'];
        }

        return $payload;
    }

    private function getDisciplineProfile(string $disciplineSlug, string $disciplineName, string $skillLevel): array
    {
        $levelLabel = ucfirst($skillLevel);

        if ($disciplineSlug === 'boxing') {
            return [
                'rules_context' => 'Aturan Tinju (Boxing): poin dihitung dari pukulan bersih dengan bagian depan sarung tinju (knuckle) ke area sasaran sah (kepala bagian depan/samping & badan di atas sabuk); dilarang memukul di bawah sabuk, belakang kepala, atau melakukan tendangan/sikutan.',
                'equipment_context' => 'Perlengkapan Boxing: sarung tinju (boxing gloves), handwrap, pelindung gigi (mouthguard), pelindung kepala (headgear untuk amatir), sepatu tinju, dan ring tinju.',
                'athlete' => [
                    'scores' => [
                        'teknik' => 83.0,
                        'step' => 81.5,
                        'cardio' => 80.0,
                        'keseimbangan' => 82.5,
                        'kecepatan' => 82.0,
                        'pertahanan' => 78.5,
                        'klip_bagus' => 3,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => "Performa pukulan Boxing (jab, cross, hook) dan footwork ring cukup stabil; fokus perbaikan pada penutupan high guard setelah kombinasi pukulan.",
                        'kelebihan' => 'Eksekusi jab pembuka untuk mengukur jarak, kombinasi 1-2 (jab-cross), serta rotasi bahu dan pinggul saat hook sudah rapi.',
                        'kekurangan' => 'High guard sering turun sesaat setelah melepaskan cross dan pergerakan kepala (head movement/slip) saat ditekan di tali ring masih kurang.',
                        'rekomendasi' => 'Latih shadow boxing dan pad work 3 hitungan (jab-cross-roll/slip) serta drill menjaga dagu tetap menunduk di balik bahu depan.',
                        'ringkasan_taktik' => "Analisis Boxing ({$levelLabel}): kontrol jarak menggunakan jab dan footwork step-drag sudah efektif, namun transisi dari pukulan ke high guard atau bob-and-weave perlu dipercepat sesuai aturan tinju.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Jab Pembuka & Kontrol Jarak Ring',
                            'time_label' => 'Ronde 1 · Menit 0:16 (Detik 16)',
                            'seconds' => 16,
                            'description' => 'Petinju melepaskan jab tajam dengan ekstensi bahu penuh untuk menjaga jarak aman sebelum masuk ke kombinasi.',
                            'alasan' => 'Kaki depan melangkah sinkron dengan jab dan tangan belakang tetap menempel di rahang menjaga pertahanan.',
                            'dampak' => 'Mengganggu ritme maju lawan dan membuka celah untuk pukulan straight/cross.',
                            'nilai_teknik' => 89,
                            'nilai_step' => 87.5,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Kombinasi Jab-Cross-Hook & Rotasi Pinggul',
                            'time_label' => 'Ronde 1 · Menit 0:33 (Detik 33)',
                            'seconds' => 33,
                            'description' => 'Kombinasi 3 pukulan mendarat bersih ke sasaran sah dengan transfer berat badan dari kaki belakang ke depan.',
                            'alasan' => 'Putaran tumit dan pinggul menjaga tenaga pukulan tetap maksimal tanpa membuat tubuh condong berlebihan.',
                            'dampak' => 'Menghasilkan pukulan kombinasi bertenaga dan menekan lawan ke arah sudut ring.',
                            'nilai_teknik' => 87.5,
                            'nilai_step' => 86,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Slip & Counter Hook Jarak Menengah',
                            'time_label' => 'Ronde 1 · Menit 1:24 (Detik 84)',
                            'seconds' => 84,
                            'description' => 'Petinju menghindari jab lawan dengan gerakan slip ke sisi luar lalu membalas dengan left hook cepat.',
                            'alasan' => 'Reaksi kepala yang tenang diikuti pivot kaki membuat sudut pukulan balik sangat akurat.',
                            'dampak' => 'Mendapatkan pukulan balik bersih ke area rahang/pelipis tanpa menerima pukulan balasan.',
                            'nilai_teknik' => 86.5,
                            'nilai_step' => 85,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'High Guard Terbuka Setelah Melepas Cross',
                            'time_label' => 'Ronde 1 · Menit 0:50 (Detik 50)',
                            'seconds' => 50,
                            'description' => 'Setelah melepaskan straight/cross, sarung tinju tidak langsung ditarik kembali ke pelipis sehingga sisi rahang terbuka.',
                            'mengapa' => 'Dalam aturan Boxing, celah sepersekian detik di area kepala menjadi sasaran utama counter hook lawan.',
                            'fokus_latihan' => 'Drill menarik pukulan secepat saat melontarkannya (snap back to guard) dan tempelkan sarung tinju di tulang pipi.',
                            'risiko' => 'Lawan dapat mendaratkan counter hook atau uppercut bersih ke rahang.',
                            'nilai_teknik' => 70,
                            'nilai_step' => 71,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Langkah Mundur Lurus Saat Ditekan ke Tali Ring',
                            'time_label' => 'Ronde 1 · Menit 1:07 (Detik 67)',
                            'seconds' => 67,
                            'description' => 'Saat lawan menekan dengan kombinasi rapat, petinju mundur lurus ke belakang tanpa melakukan pivot atau bob and weave.',
                            'mengapa' => 'Mundur lurus membuat posisi cepat terjebak di tali/sudut ring dan menyulitkan pertahanan.',
                            'fokus_latihan' => 'Latihan footwork pivot ke samping (angle out) serta rolling/bob and weave untuk keluar dari tekanan.',
                            'risiko' => 'Terpojok di sudut ring dan menerima rangkaian pukulan ke badan maupun kepala.',
                            'nilai_teknik' => 71.5,
                            'nilai_step' => 72,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Akurasi jab pembuka, kombinasi pukulan 1-2-3, dan kontrol jarak di tengah ring sudah cukup solid.',
                        'weaknesses' => 'Penarikan tangan kembali ke posisi high guard setelah memukul masih terlambat dan head movement saat bertahan perlu ditingkatkan.',
                        'opportunities' => 'Berpeluang mendominasi poin ronde melalui variasi body shot (hook ke rusuk) dan pivot keluar dari sudut ring.',
                        'threats' => 'Jika stamina menurun di ronde akhir, kebiasaan menurunkan sarung tinju dan mundur lurus berisiko terkena counter punch bersih.',
                    ],
                ],
                'opponent' => [
                    'scores' => [
                        'teknik' => 79.5,
                        'step' => 78.0,
                        'cardio' => 77.5,
                        'keseimbangan' => 79.0,
                        'kecepatan' => 80.5,
                        'pertahanan' => 76.0,
                        'klip_bagus' => 2,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Lawan bertipe agresif dengan tekanan maju dan pukulan hook lebar, namun pertahanan tubuh (body defense) dan jarak jab-nya masih mudah ditembus.',
                        'kelebihan' => 'Kecepatan masuk jarak dekat (closing distance) dan keberanian melepaskan kombinasi hook kanan-kiri.',
                        'kekurangan' => 'Ayunan hook terlalu lebar (telegraphed) dan dagu sering terangkat saat melangkah maju.',
                        'rekomendasi' => 'Manfaatkan jab tajam untuk memotong langkah masuk lawan dan balas dengan straight cepat saat lawan mengayun hook lebar.',
                        'ringkasan_taktik' => "Analisis Lawan Boxing ({$levelLabel}): lawan mengandalkan tekanan jarak dekat dan hook keras, tetapi rentan terhadap counter straight dan body shot.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Tekanan Maju & Body Hook Jarak Dekat',
                            'time_label' => 'Ronde 1 · Menit 0:22 (Detik 22)',
                            'seconds' => 22,
                            'description' => 'Lawan berhasil menutup jarak dengan double step dan melepaskan body hook ke area rusuk.',
                            'alasan' => 'Tekanan konstan membuat ruang gerak di tengah ring menyempit.',
                            'dampak' => 'Memaksa pertahanan turun untuk melindungi rusuk.',
                            'nilai_teknik' => 84,
                            'nilai_step' => 82,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Kombinasi Overhand Kanan Cepat',
                            'time_label' => 'Ronde 1 · Menit 1:10 (Detik 70)',
                            'seconds' => 70,
                            'description' => 'Lawan menyelipkan pukulan overhand kanan melewati jab rendah.',
                            'alasan' => 'Pelepasan pukulan eksplosif saat melihat bahu depan turun.',
                            'dampak' => 'Berpotensi mencuri poin jika high guard tidak rapat.',
                            'nilai_teknik' => 82.5,
                            'nilai_step' => 80,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Ayunan Hook Lebar & Dagu Terbuka',
                            'time_label' => 'Ronde 1 · Menit 0:40 (Detik 40)',
                            'seconds' => 40,
                            'description' => 'Saat melepaskan hook kiri, tangan lawan ditarik terlalu jauh ke belakang sehingga jalur pukulan terbaca.',
                            'mengapa' => 'Gerakan awal (telegraph) memberi waktu bagi lawan untuk melakukan counter straight lebih cepat.',
                            'fokus_latihan' => 'Pukulan pendek dari rahang tanpa menarik siku terlalu jauh ke belakang.',
                            'risiko' => 'Sangat rentan terkena counter jab-cross lurus di garis tengah.',
                            'nilai_teknik' => 68,
                            'nilai_step' => 70,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Pertahanan Tengah Terbuka Saat Clinch Lepas',
                            'time_label' => 'Ronde 1 · Menit 1:30 (Detik 90)',
                            'seconds' => 90,
                            'description' => 'Setelah keluar dari clinch, lawan menurunkan kedua sarung tinju di bawah dagu.',
                            'mengapa' => 'Transisi keluar clinch tetap dihitung aktif selama wasit belum memberi aba-aba break.',
                            'fokus_latihan' => 'Tetap angkat high guard saat melangkah mundur dari clinch.',
                            'risiko' => 'Mudah terkena pukulan susulan saat memisahkan diri.',
                            'nilai_teknik' => 69.5,
                            'nilai_step' => 71,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Agresivitas maju, tekanan jarak dekat, dan power pukulan hook cukup berbahaya.',
                        'weaknesses' => 'Ayunan pukulan lebar, dagu mudah terangkat, dan pertahanan garis tengah terbuka.',
                        'opportunities' => 'Dapat mendominasi jika berhasil memaksa pertarungan jarak rapat (inside fighting) di tali ring.',
                        'threats' => 'Sangat rentan terhadap counter straight cepat dan body shot saat terlalu bernafsu mengejar.',
                    ],
                ],
            ];
        }

        if ($disciplineSlug === 'taekwondo') {
            return [
                'rules_context' => 'Aturan Taekwondo (Kyorugi WT): poin sah diperoleh dari tendangan tepat ke hogu (pelindung dada) dan kepala dengan teknik kaki sah serta pukulan lurus ke hogu; dilarang menendang di bawah pinggang atau memukul wajah.',
                'equipment_context' => 'Perlengkapan Taekwondo: dobok, hogu (pelindung dada/body protector), headguard, pelindung lengan (forearm guard), pelindung tulang kering (shin guard), instep protector, dan matras pertandingan.',
                'athlete' => [
                    'scores' => [
                        'teknik' => 82.5,
                        'step' => 83.0,
                        'cardio' => 80.5,
                        'keseimbangan' => 81.5,
                        'kecepatan' => 84.0,
                        'pertahanan' => 77.5,
                        'klip_bagus' => 3,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Kecepatan tendangan dollyo chagi dan sliding footwork sudah baik; fokus perbaikan pada pemulihan guard lengan dan keseimbangan kaki tumpu setelah tendangan tinggi.',
                        'kelebihan' => 'Eksekusi dollyo chagi dan yeop chagi cepat dengan jangkauan hogu yang akurat serta perpindahan step ringan.',
                        'kekurangan' => 'Posisi tangan (guarding) sering turun saat melakukan tendangan beruntun dan kaki tendang lambat ditarik kembali ke posisi kuda-kuda.',
                        'rekomendasi' => 'Latih double kick target pad dengan penekanan chamber-rechamber cepat serta jaga posisi tangan di depan hogu.',
                        'ringkasan_taktik' => "Analisis Taekwondo ({$levelLabel}): kecepatan serangan kaki ke hogu dan kelincahan step sudah unggul, namun kontrol keseimbangan pasca-tendangan perlu ditingkatkan agar tidak kehilangan poin balasan.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Dollyo Chagi Cepat ke Area Hogu',
                            'time_label' => 'Ronde 1 · Menit 0:16 (Detik 16)',
                            'seconds' => 16,
                            'description' => 'Atlet melakukan sliding step lalu melepaskan dollyo chagi bersih tepat ke sasaran hogu lawan.',
                            'alasan' => 'Putaran pinggul dan tarikan lutut (chamber) berlangsung cepat sehingga lawan terlambat memblok.',
                            'dampak' => 'Menghasilkan poin bersih ke hogu dan menjaga inisiatif serangan.',
                            'nilai_teknik' => 89,
                            'nilai_step' => 88,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Yeop Chagi Penahan Jarak (Cut Kick)',
                            'time_label' => 'Ronde 1 · Menit 0:33 (Detik 33)',
                            'seconds' => 33,
                            'description' => 'Menggunakan yeop chagi kaki depan untuk menghentikan laju tendangan masuk lawan.',
                            'alasan' => 'Timing pengangkatan lutut tepat saat lawan mulai melangkah masuk.',
                            'dampak' => 'Mematahkan momentum serangan lawan sekaligus menjaga jarak aman di matras.',
                            'nilai_teknik' => 87,
                            'nilai_step' => 86.5,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Counter Dwit Chagi Saat Lawan Menyerang',
                            'time_label' => 'Ronde 1 · Menit 1:24 (Detik 84)',
                            'seconds' => 84,
                            'description' => 'Atlet membaca tendangan beruntun lawan lalu berputar cepat melepaskan dwit chagi ke arah hogu.',
                            'alasan' => 'Poros kaki tumpu stabil dan pandangan tetap mengunci sasaran sebelum kaki dilepas.',
                            'dampak' => 'Peluang poin besar serta mematahkan agresivitas lawan.',
                            'nilai_teknik' => 88,
                            'nilai_step' => 85.5,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Penarikan Kaki Lambat Setelah Tendangan Tinggi',
                            'time_label' => 'Ronde 1 · Menit 0:50 (Detik 50)',
                            'seconds' => 50,
                            'description' => 'Setelah melepaskan tendangan ke arah headguard, kaki jatuh terlalu berat ke depan tanpa rechamber.',
                            'mengapa' => 'Kaki yang jatuh terbuka membuat hogu terbuka lebar untuk counter cepat lawan.',
                            'fokus_latihan' => 'Latih snap-back lutut (rechamber) setelah tendangan sebelum mendarat ke matras.',
                            'risiko' => 'Lawan langsung membalas dengan dollyo chagi atau dwit chagi ke hogu.',
                            'nilai_teknik' => 70.5,
                            'nilai_step' => 71,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Guard Lengan Turun Saat Adu Jarak Dekat',
                            'time_label' => 'Ronde 1 · Menit 1:07 (Detik 67)',
                            'seconds' => 67,
                            'description' => 'Saat clinch atau jarak sangat dekat, kedua lengan turun dari posisi melindungi hogu.',
                            'mengapa' => 'Dalam aturan Kyorugi, jireugi (pukulan lurus) maupun tendangan pendek tetap masuk poin jika hogu terbuka.',
                            'fokus_latihan' => 'Biasakan forearm guard tetap menempel di depan hogu saat jarak rapat.',
                            'risiko' => 'Kehilangan poin mudah akibat pukulan lurus atau tendangan jarak dekat lawan.',
                            'nilai_teknik' => 71,
                            'nilai_step' => 72,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Kecepatan tendangan dollyo chagi, cut kick kaki depan, dan kelincahan footwork di matras sudah sangat baik.',
                        'weaknesses' => 'Rechamber kaki pasca-tendangan tinggi dan perlindungan hogu saat jarak rapat masih kurang konsisten.',
                        'opportunities' => 'Berpotensi mencetak poin tinggi melalui kombinasi tendangan ke hogu disambung variasi tendangan kepala.',
                        'threats' => 'Jika keseimbangan goyah saat mendarat, lawan dapat memanfaatkan celah untuk counter dwit chagi atau terkena gam-jeom akibat jatuh.',
                    ],
                ],
                'opponent' => [
                    'scores' => [
                        'teknik' => 78.5,
                        'step' => 79.0,
                        'cardio' => 78.0,
                        'keseimbangan' => 77.5,
                        'kecepatan' => 80.0,
                        'pertahanan' => 75.5,
                        'klip_bagus' => 2,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Lawan aktif menekan dengan tendangan beruntun kaki depan, namun sisi samping hogu sering terbuka saat berputar.',
                        'kelebihan' => 'Frekuensi serangan kaki depan (cut kick & double dollyo) cukup tinggi.',
                        'kekurangan' => 'Keseimbangan tubuh condong ke belakang saat menghadapi serangan balik cepat.',
                        'rekomendasi' => 'Gunakan feint (tipuan step) untuk memancing kaki depan lawan terangkat, lalu serang sisi hogu yang terbuka.',
                        'ringkasan_taktik' => "Analisis Lawan Taekwondo ({$levelLabel}): lawan dominan menggunakan kaki depan, namun rentan saat dipaksa mundur cepat.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Serangan Kaki Depan Beruntun',
                            'time_label' => 'Ronde 1 · Menit 0:24 (Detik 24)',
                            'seconds' => 24,
                            'description' => 'Lawan mengangkat kaki depan untuk menekan ruang gerak menuju sudut matras.',
                            'alasan' => 'Kontrol kaki depan cukup aktif menjaga tempo.',
                            'dampak' => 'Membuat lawan ragu masuk tanpa persiapan.',
                            'nilai_teknik' => 83,
                            'nilai_step' => 82,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Pukulan Lurus (Jireugi) ke Hogu',
                            'time_label' => 'Ronde 1 · Menit 1:12 (Detik 72)',
                            'seconds' => 72,
                            'description' => 'Lawan melepaskan pukulan lurus bertenaga ke hogu saat jarak rapat.',
                            'alasan' => 'Memanfaatkan momen ketika guard lengan terbuka.',
                            'dampak' => 'Berpotensi mencuri poin tambahan di jarak dekat.',
                            'nilai_teknik' => 81,
                            'nilai_step' => 80,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Sisi Hogu Terbuka Saat Menendang',
                            'time_label' => 'Ronde 1 · Menit 0:42 (Detik 42)',
                            'seconds' => 42,
                            'description' => 'Lawan membuka lengan terlalu lebar saat melakukan dollyo chagi.',
                            'mengapa' => 'Area hogu menjadi sasaran empuk untuk counter tendangan lurus atau sabit.',
                            'fokus_latihan' => 'Tutup sisi badan dengan lengan saat memutar pinggul.',
                            'risiko' => 'Mudah terkena tendangan balik tepat ke hogu.',
                            'nilai_teknik' => 69,
                            'nilai_step' => 70,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Kaki Tumpu Goyah Saat Mundur',
                            'time_label' => 'Ronde 1 · Menit 1:28 (Detik 88)',
                            'seconds' => 88,
                            'description' => 'Saat didorong keluar garis, kaki tumpu lawan kehilangan stabilitas.',
                            'mengapa' => 'Berisiko terkena penalti (gam-jeom) keluar batas matras atau terjatuh.',
                            'fokus_latihan' => 'Latih step menyamping (side step) di pinggir matras.',
                            'risiko' => 'Kehilangan poin penalti dan momentum ronde.',
                            'nilai_teknik' => 70,
                            'nilai_step' => 69,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Aktif menekan dengan kaki depan dan berani adu jarak dekat.',
                        'weaknesses' => 'Pertahanan sisi hogu terbuka dan stabilitas di pinggir matras lemah.',
                        'opportunities' => 'Dapat mencetak poin jika lawan pasif dan membiarkan jarak tendangan bebas.',
                        'threats' => 'Rentan terkena counter tendangan cepat dan penalti garis matras.',
                    ],
                ],
            ];
        }

        if ($disciplineSlug === 'muay_thai') {
            return [
                'rules_context' => 'Aturan Muay Thai: menggunakan 8 tungkai (tinju, siku/elbow, lutut/knee, dan tendangan/kick) serta clinch (plam); poin menilai kekuatan, keseimbangan, serangan bersih yang menggoyahkan lawan, dan dominasi ring.',
                'equipment_context' => 'Perlengkapan Muay Thai: sarung tinju Muay Thai, handwrap, pelindung gigi, pelindung kemaluan, celana Muay Thai, shin guard (latihan/amatir), dan ring pertandingan.',
                'athlete' => [
                    'scores' => [
                        'teknik' => 82.0,
                        'step' => 80.5,
                        'cardio' => 81.0,
                        'keseimbangan' => 82.5,
                        'kecepatan' => 80.5,
                        'pertahanan' => 78.5,
                        'klip_bagus' => 3,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Penggunaan teep (push kick) dan roundhouse kick sudah efektif menjaga ritme; fokus perbaikan pada kecepatan check tendangan dan kontrol posisi kepala saat clinch.',
                        'kelebihan' => 'Jarak teep sangat akurat untuk memutus serangan maju lawan serta kombinasi jab-cross-low kick mendarat solid.',
                        'kekurangan' => 'Reaksi angkat tulang kering (shin check) terhadap low kick lawan agak terlambat dan postur saat masuk clinch masih terlalu membungkuk.',
                        'rekomendasi' => 'Latih drill shin check cepat diikuti counter straight-knee serta perkuat postur leher saat clinch (plam).',
                        'ringkasan_taktik' => "Analisis Muay Thai ({$levelLabel}): keseimbangan serangan 8 tungkai dan kontrol jarak dengan teep sudah baik, tinggal memperketat pertahanan check tendangan dan dominasi clinch.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Teep (Push Kick) Penjaga Jarak Ring',
                            'time_label' => 'Ronde 1 · Menit 0:16 (Detik 16)',
                            'seconds' => 16,
                            'description' => 'Atlet melepaskan teep kaki depan tepat ke ulu hati/perut lawan saat lawan hendak masuk.',
                            'alasan' => 'Dorongan pinggul penuh dengan kaki tumpu kokoh membuat laju lawan terhenti total.',
                            'dampak' => 'Mengontrol tempo ring dan merusak keseimbangan maju lawan.',
                            'nilai_teknik' => 88.5,
                            'nilai_step' => 87,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Kombinasi Jab-Cross Diakhiri Low Kick',
                            'time_label' => 'Ronde 1 · Menit 0:33 (Detik 33)',
                            'seconds' => 33,
                            'description' => 'Pukulan atas mengalihkan guard lawan ke kepala sebelum low kick menghantam paha luar.',
                            'alasan' => 'Perpindahan sudut langkah kaki depan membuka torsi pinggul maksimal untuk tendangan.',
                            'dampak' => 'Mengurangi mobilitas lawan dan mengumpulkan poin dominasi ring.',
                            'nilai_teknik' => 87.5,
                            'nilai_step' => 86,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Serangan Lutut (Knee Strike) dalam Clinch',
                            'time_label' => 'Ronde 1 · Menit 1:24 (Detik 84)',
                            'seconds' => 84,
                            'description' => 'Saat masuk jarak clinch (plam), atlet mengunci bahu lawan dan melancarkan knee strike ke rusuk.',
                            'alasan' => 'Tarikan tangan seirama dengan dorongan lutut membuat serangan bertenaga tanpa kehilangan keseimbangan.',
                            'dampak' => 'Menguras stamina lawan dan unggul poin di jarak rapat.',
                            'nilai_teknik' => 86.5,
                            'nilai_step' => 85,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Terlambat Melakukan Check pada Low Kick Lawan',
                            'time_label' => 'Ronde 1 · Menit 0:50 (Detik 50)',
                            'seconds' => 50,
                            'description' => 'Saat lawan melepaskan tendangan ke kaki depan, tulang kering belum terangkat untuk melakukan block/check.',
                            'mengapa' => 'Menerima low kick tanpa check mengurangi keseimbangan dan poin penilaian juri Muay Thai.',
                            'fokus_latihan' => 'Latihan refleks angkat lutut ke arah luar (shin check) dengan posisi guard tangan tetap rapat.',
                            'risiko' => 'Kaki tumpu melemah dan mudah disapu atau dijatuhkan pada ronde berikutnya.',
                            'nilai_teknik' => 70,
                            'nilai_step' => 71,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Postur Kepala Terlalu Rendah Saat Masuk Clinch',
                            'time_label' => 'Ronde 1 · Menit 1:07 (Detik 67)',
                            'seconds' => 67,
                            'description' => 'Saat mendekat untuk clinch, kepala menunduk sehingga lawan mudah mengunci leher (collar tie).',
                            'mengapa' => 'Dalam aturan Muay Thai, posisi kepala lebih rendah memudahkan lawan mengontrol keseimbangan dan melepaskan knee.',
                            'fokus_latihan' => 'Masuk clinch dengan posisi dagu tegak, bahu rapat, dan tangan mengontrol bagian dalam lengan lawan.',
                            'risiko' => 'Lawan mendominasi clinch dan melepaskan serangan lutut maupun sikutan pendek.',
                            'nilai_teknik' => 71,
                            'nilai_step' => 71.5,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Kontrol jarak dengan teep, kombinasi pukulan-low kick, dan serangan lutut saat clinch sudah efektif.',
                        'weaknesses' => 'Refleks shin check terhadap tendangan kaki dan kontrol postur awal saat masuk clinch masih perlu diasah.',
                        'opportunities' => 'Berpeluang mendominasi poin lewat kombinasi pukulan lalu body kick bertenaga dan sweep di clinch.',
                        'threats' => 'Jika low kick lawan terus masuk tanpa check, kestabilan langkah dan keseimbangan di akhir ronde akan terganggu.',
                    ],
                ],
                'opponent' => [
                    'scores' => [
                        'teknik' => 78.5,
                        'step' => 77.5,
                        'cardio' => 79.0,
                        'keseimbangan' => 78.0,
                        'kecepatan' => 79.5,
                        'pertahanan' => 76.0,
                        'klip_bagus' => 2,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Lawan mengandalkan low kick keras dan tekanan maju, namun pertahanan terhadap teep lurus dan counter pukulan masih terbuka.',
                        'kelebihan' => 'Tendangan low kick bertenaga dan ketahanan fisik yang cukup stabil.',
                        'kekurangan' => 'Guard atas sering turun saat bersiap menendang dan mudah terdorong mundur oleh teep.',
                        'rekomendasi' => 'Putus ritme low kick lawan dengan teep tepat waktu atau lakukan shin check lalu balas dengan cross-hook.',
                        'ringkasan_taktik' => "Analisis Lawan Muay Thai ({$levelLabel}): lawan fokus pada tendangan kaki keras namun rentan terhadap serangan garis tengah.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Low Kick Kanan Bertenaga',
                            'time_label' => 'Ronde 1 · Menit 0:25 (Detik 25)',
                            'seconds' => 25,
                            'description' => 'Lawan melepaskan low kick keras ke paha luar dengan rotasi pinggul penuh.',
                            'alasan' => 'Eksekusi saat kaki depan lawan belum siap check.',
                            'dampak' => 'Memberikan tekanan fisik pada kaki tumpu.',
                            'nilai_teknik' => 84,
                            'nilai_step' => 81,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Kontrol Leher Saat Clinch',
                            'time_label' => 'Ronde 1 · Menit 1:15 (Detik 75)',
                            'seconds' => 75,
                            'description' => 'Lawan mencoba mengunci leher atas untuk menarik keseimbangan.',
                            'alasan' => 'Memanfaatkan posisi kepala yang sempat menunduk.',
                            'dampak' => 'Membuka ruang untuk serangan lutut jarak dekat.',
                            'nilai_teknik' => 81.5,
                            'nilai_step' => 79.5,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Guard Atas Terbuka Saat Menendang',
                            'time_label' => 'Ronde 1 · Menit 0:44 (Detik 44)',
                            'seconds' => 44,
                            'description' => 'Tangan lawan turun mengayun ke samping saat melepaskan tendangan.',
                            'mengapa' => 'Wajah menjadi tidak terlindungi terhadap counter straight.',
                            'fokus_latihan' => 'Jaga satu tangan tetap menempel di pelipis saat menendang.',
                            'risiko' => 'Sangat rentan terkena counter punch keras.',
                            'nilai_teknik' => 68.5,
                            'nilai_step' => 70,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Keseimbangan Goyah Saat Terkena Teep',
                            'time_label' => 'Ronde 1 · Menit 1:32 (Detik 92)',
                            'seconds' => 92,
                            'description' => 'Lawan terdorong ke belakang cukup jauh saat menerima teep di tengah ring.',
                            'mengapa' => 'Berat badan terlalu condong ke depan saat melangkah.',
                            'fokus_latihan' => 'Latih parry teep dan jaga pusat gravitasi tetap seimbang.',
                            'risiko' => 'Kehilangan poin keseimbangan di mata juri.',
                            'nilai_teknik' => 69,
                            'nilai_step' => 69.5,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Power low kick dan daya tahan fisik cukup baik.',
                        'weaknesses' => 'Guard terbuka saat menendang dan mudah goyah oleh teep.',
                        'opportunities' => 'Berbahaya jika berhasil memperlambat pergerakan kaki lawan.',
                        'threats' => 'Rentan terkena counter pukulan lurus dan kehilangan keseimbangan.',
                    ],
                ],
            ];
        }

        if ($disciplineSlug === 'pencak_silat') {
            return [
                'rules_context' => 'Aturan Pencak Silat (IPSI): poin sah diperoleh dari serangan pukulan atau tendangan ke bidang sasaran badan (pelindung badan/body protector) serta teknik jatuhan/bantingan yang sah; dilarang menyerang area wajah/kepala dan area terlarang.',
                'equipment_context' => 'Perlengkapan Pencak Silat: seragam silat (baju & celana hitam beserta sabuk), pelindung badan (body protector), pelindung tulang kering, pelindung kemaluan, dan matras gelanggang.',
                'athlete' => [
                    'scores' => [
                        'teknik' => 81.7,
                        'step' => 80.5,
                        'cardio' => 79.0,
                        'keseimbangan' => 82.0,
                        'kecepatan' => 80.0,
                        'pertahanan' => 77.5,
                        'klip_bagus' => 3,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Performa teknik Pencak Silat (kuda-kuda, tendangan sabit, dan langkah pola) cukup stabil; fokus perbaikan pada pemulihan sikap pasang dan pertahanan terhadap tangkapan/sapuan.',
                        'kelebihan' => 'Eksekusi tendangan sabit ke body protector, kontrol jarak dengan sikap pasang, dan ritme langkah terjaga baik.',
                        'kekurangan' => 'Pemulihan sikap pasang pasca-serangan agak lambat dan kaki tumpuan saat tendangan ditahan masih sedikit goyah.',
                        'rekomendasi' => 'Latih pengulangan 3 hitungan (serang - tarik sikap pasang - geser sudut) serta kokohkan kuda-kuda saat menerima tangkapan.',
                        'ringkasan_taktik' => "Analisis Pencak Silat ({$levelLabel}): serangan ke bidang sasaran body protector dan kontrol jarak sudah baik, namun pemulihan sikap pasang dan antisipasi sapuan perlu ditingkatkan.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Serangan Pembuka & Sikap Pasang Terukur',
                            'time_label' => 'Ronde 1 · Menit 0:16 (Detik 16)',
                            'seconds' => 16,
                            'description' => 'Pesilat menjaga jarak serang dengan sikap pasang rapi sebelum melepaskan pukulan lurus ke body protector.',
                            'alasan' => 'Keseimbangan kuda-kuda dan koordinasi langkah pola terjaga sehingga serangan tepat sasaran.',
                            'dampak' => 'Menghentikan momentum maju lawan sekaligus membuka peluang poin bersih.',
                            'nilai_teknik' => 89,
                            'nilai_step' => 87.5,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Tendangan Sabit & Keseimbangan Tubuh',
                            'time_label' => 'Ronde 1 · Menit 0:33 (Detik 33)',
                            'seconds' => 33,
                            'description' => 'Tendangan sabit mendarat bersih di body protector lawan dengan putaran pinggul stabil.',
                            'alasan' => 'Pesilat masuk ke jarak serang dengan langkah rapi dan menjaga titik keseimbangan kuda-kuda.',
                            'dampak' => 'Menghasilkan poin tendangan bersih tanpa membuat tubuh goyah saat menarik kaki.',
                            'nilai_teknik' => 87.5,
                            'nilai_step' => 86,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Elakan & Serangan Balik (Counter) Tepat Waktu',
                            'time_label' => 'Ronde 1 · Menit 1:24 (Detik 84)',
                            'seconds' => 84,
                            'description' => 'Pesilat membaca arah serangan lawan, melakukan elakan, dan langsung membalas ke bidang sasaran.',
                            'alasan' => 'Reaksi menghindar diikuti langkah masuk cepat membuat serangan balik tepat ke body protector.',
                            'dampak' => 'Menghasilkan poin bersih sekaligus mematahkan ritme serangan lawan.',
                            'nilai_teknik' => 86.5,
                            'nilai_step' => 85,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Sikap Pasang Terbuka Saat Masuk Jarak Dekat',
                            'time_label' => 'Ronde 1 · Menit 0:50 (Detik 50)',
                            'seconds' => 50,
                            'description' => 'Saat masuk jarak dekat, kedua tangan turun sejenak sehingga area body protector terbuka.',
                            'mengapa' => 'Celah sepersekian detik saat masuk jarak dekat rawan terkena pukulan atau tangkapan lawan.',
                            'fokus_latihan' => 'Tutup area dada dengan sikap pasang sebelum melangkah masuk.',
                            'risiko' => 'Lawan dapat melepaskan pukulan balasan ke body protector atau melakukan bantingan.',
                            'nilai_teknik' => 69.5,
                            'nilai_step' => 70.5,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Keseimbangan Goyah Saat Tendangan Ditangkap',
                            'time_label' => 'Ronde 1 · Menit 1:07 (Detik 67)',
                            'seconds' => 67,
                            'description' => 'Saat tendangan ditahan/ditangkap lawan, kaki tumpuan kurang kokoh sehingga posisi tubuh miring.',
                            'mengapa' => 'Jika keseimbangan goyah setelah tendangan ditahan, lawan bisa langsung melakukan sapuan atau jatuhan.',
                            'fokus_latihan' => 'Tarik kaki cepat setelah tendangan dan kokohkan kaki tumpuan kuda-kuda.',
                            'risiko' => 'Lawan berpeluang melakukan sapuan atau bantingan bernilai poin besar.',
                            'nilai_teknik' => 71,
                            'nilai_step' => 72,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Penguasaan teknik dasar Pencak Silat, sikap pasang, dan akurasi ke body protector sudah rapi.',
                        'weaknesses' => 'Pemulihan kuda-kuda setelah menyerang masih agak terlambat dan pertahanan terhadap tangkapan kaki perlu diperkuat.',
                        'opportunities' => 'Memiliki ruang besar untuk meningkatkan variasi elakan, tangkapan, dan teknik jatuhan sah.',
                        'threats' => 'Jika kelelahan meningkat di akhir babak, penurunan sikap pasang dapat memicu serangan balik dan sapuan lawan.',
                    ],
                ],
                'opponent' => [
                    'scores' => [
                        'teknik' => 78.0,
                        'step' => 77.5,
                        'cardio' => 77.0,
                        'keseimbangan' => 76.5,
                        'kecepatan' => 78.5,
                        'pertahanan' => 75.0,
                        'klip_bagus' => 2,
                        'klip_kurang' => 2,
                    ],
                    'summary' => [
                        'kesimpulan' => 'Lawan aktif mencoba tangkapan kaki dan sapuan bawah, namun kuda-kuda sering terbuka saat memburu serangan.',
                        'kelebihan' => 'Refleks tangan untuk menangkap tendangan yang terlambat ditarik cukup baik.',
                        'kekurangan' => 'Langkah masuk terlalu lurus sehingga mudah dibaca dengan elakan samping.',
                        'rekomendasi' => 'Gunakan serangan tipuan lalu tarik kaki cepat atau arahkan sudut langkah keluar dari jangkauan tangkapan lawan.',
                        'ringkasan_taktik' => "Analisis Lawan Pencak Silat ({$levelLabel}): lawan menunggu peluang tangkapan dan sapuan, tetapi rentan terhadap kombinasi cepat dan elakan menyudut.",
                    ],
                    'poin_positif' => [
                        [
                            'round' => 1,
                            'title' => 'Tangkapan Kaki & Upaya Sapuan',
                            'time_label' => 'Ronde 1 · Menit 0:24 (Detik 24)',
                            'seconds' => 24,
                            'description' => 'Lawan sigap membaca tendangan yang lambat ditarik dan mencoba melakukan tangkapan.',
                            'alasan' => 'Posisi tangan siap di dekat garis pinggang.',
                            'dampak' => 'Mengancam keseimbangan jika penarikan kaki tidak cepat.',
                            'nilai_teknik' => 83,
                            'nilai_step' => 80,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Pukulan Bandul Jarak Dekat',
                            'time_label' => 'Ronde 1 · Menit 1:14 (Detik 74)',
                            'seconds' => 74,
                            'description' => 'Lawan melontarkan pukulan ke arah body protector saat jarak rapat.',
                            'alasan' => 'Memanfaatkan celah sikap pasang yang sempat turun.',
                            'dampak' => 'Berpotensi menambah poin serangan tangan.',
                            'nilai_teknik' => 81,
                            'nilai_step' => 79,
                        ],
                    ],
                    'perlu_diperbaiki' => [
                        [
                            'round' => 1,
                            'title' => 'Langkah Lurus Saat Mengejar',
                            'time_label' => 'Ronde 1 · Menit 0:42 (Detik 42)',
                            'seconds' => 42,
                            'description' => 'Lawan melangkah lurus tanpa variasi sudut saat mengejar.',
                            'mengapa' => 'Mudah diantisipasi dengan elakan dan tendangan samping/T.',
                            'fokus_latihan' => 'Variasikan arah langkah pola sebelum menyerang.',
                            'risiko' => 'Terkena serangan balik bersih ke body protector.',
                            'nilai_teknik' => 69,
                            'nilai_step' => 68.5,
                        ],
                        [
                            'round' => 1,
                            'title' => 'Kuda-Kuda Terbuka Setelah Gagal Menangkap',
                            'time_label' => 'Ronde 1 · Menit 1:29 (Detik 89)',
                            'seconds' => 89,
                            'description' => 'Saat tangkapan meleset, posisi badan lawan condong ke depan.',
                            'mengapa' => 'Mengurangi keseimbangan pertahanan body protector.',
                            'fokus_latihan' => 'Segera kembali ke sikap pasang apabila tangkapan gagal.',
                            'risiko' => 'Rentan terkena tendangan susulan atau balasan cepat.',
                            'nilai_teknik' => 69.5,
                            'nilai_step' => 70,
                        ],
                    ],
                    'swot' => [
                        'strengths' => 'Aktif mencari peluang tangkapan tendangan dan serangan jarak dekat.',
                        'weaknesses' => 'Pola langkah terlalu lurus dan keseimbangan goyah saat tangkapan gagal.',
                        'opportunities' => 'Dapat mencetak poin jatuhan bila lawan lambat menarik tendangan.',
                        'threats' => 'Rentan terhadap elakan menyudut dan serangan balik cepat.',
                    ],
                ],
            ];
        }

        // Default / Cabang bela diri lainnya
        return [
            'rules_context' => "Aturan {$disciplineName}: penilaian mengacu pada ketepatan teknik serang dan bertahan sesuai regulasi resmi cabang {$disciplineName}, kontrol jarak, serta sportivitas di arena.",
            'equipment_context' => "Perlengkapan {$disciplineName}: seragam dan pelindung standar pertandingan cabang {$disciplineName}.",
            'athlete' => [
                'scores' => [
                    'teknik' => 81.5,
                    'step' => 80.0,
                    'cardio' => 79.5,
                    'keseimbangan' => 81.5,
                    'kecepatan' => 80.0,
                    'pertahanan' => 78.0,
                    'klip_bagus' => 3,
                    'klip_kurang' => 2,
                ],
                'summary' => [
                    'kesimpulan' => "Performa teknik {$disciplineName} dan footwork cukup stabil; fokus perbaikan pada pemulihan posisi bertahan pasca-serangan.",
                    'kelebihan' => "Eksekusi teknik {$disciplineName}, kontrol jarak, dan ritme langkah terjaga dengan baik.",
                    'kekurangan' => 'Pemulihan pertahanan pasca-serangan agak lambat dan langkah mundur saat tekanan jarak dekat masih terlalu lurus.',
                    'rekomendasi' => 'Latih pengulangan 3 hitungan (serang - tarik pertahanan - reset posisi) serta langkah menyudut saat bertahan.',
                    'ringkasan_taktik' => "Analisis {$disciplineName} ({$levelLabel}): serangan dan kontrol jarak sudah baik, namun pemulihan pertahanan dan keseimbangan setelah menyerang perlu ditingkatkan.",
                ],
                'poin_positif' => [
                    [
                        'round' => 1,
                        'title' => 'Serangan Pembuka & Kontrol Jarak Terukur',
                        'time_label' => 'Ronde 1 · Menit 0:16 (Detik 16)',
                        'seconds' => 16,
                        'description' => 'Atlet mampu menjaga jarak serang dengan langkah pembuka yang rapi sebelum melepaskan kombinasi serangan bersih.',
                        'alasan' => 'Keseimbangan pinggul dan koordinasi langkah terjaga sehingga serangan tepat sasaran.',
                        'dampak' => 'Menghentikan momentum maju lawan sekaligus membuka peluang poin bersih.',
                        'nilai_teknik' => 88,
                        'nilai_step' => 86.5,
                    ],
                    [
                        'round' => 1,
                        'title' => 'Kombinasi Teknik & Keseimbangan Tubuh',
                        'time_label' => 'Ronde 1 · Menit 0:33 (Detik 33)',
                        'seconds' => 33,
                        'description' => 'Keseimbangan tubuh terjaga baik saat mengeksekusi kombinasi teknik utama.',
                        'alasan' => 'Atlet masuk ke jarak serang dengan langkah rapi dan menjaga pusat gravitasi tetap stabil.',
                        'dampak' => 'Kombinasi serangan tetap bertenaga tanpa membuat posisi tubuh goyah.',
                        'nilai_teknik' => 87,
                        'nilai_step' => 85.5,
                    ],
                    [
                        'round' => 1,
                        'title' => 'Serangan Balik (Counter) & Ketepatan Waktu',
                        'time_label' => 'Ronde 1 · Menit 1:24 (Detik 84)',
                        'seconds' => 84,
                        'description' => 'Atlet membaca niat serangan lawan dengan cermat dan langsung membalas saat pertahanan lawan terbuka.',
                        'alasan' => 'Reaksi menghindar diikuti langkah masuk cepat membuat serangan balik tepat sasaran.',
                        'dampak' => 'Menghasilkan poin bersih sekaligus mematahkan ritme serangan lawan.',
                        'nilai_teknik' => 86,
                        'nilai_step' => 85,
                    ],
                ],
                'perlu_diperbaiki' => [
                    [
                        'round' => 1,
                        'title' => 'Posisi Guard Terbuka Saat Masuk Jarak Dekat',
                        'time_label' => 'Ronde 1 · Menit 0:50 (Detik 50)',
                        'seconds' => 50,
                        'description' => 'Saat hendak masuk jarak dekat, posisi guard turun sejenak sehingga area sasaran terbuka.',
                        'mengapa' => 'Celah sepersekian detik saat masuk jarak dekat rawan terkena serangan balasan.',
                        'fokus_latihan' => 'Tutup area sasaran dengan guard sebelum melangkah masuk.',
                        'risiko' => 'Lawan dapat melepaskan serangan balik cepat.',
                        'nilai_teknik' => 70,
                        'nilai_step' => 71,
                    ],
                    [
                        'round' => 1,
                        'title' => 'Langkah Mundur Lurus Saat Ditekan',
                        'time_label' => 'Ronde 1 · Menit 1:07 (Detik 67)',
                        'seconds' => 67,
                        'description' => 'Saat lawan menekan, atlet cenderung mundur lurus tanpa mengubah sudut langkah.',
                        'mengapa' => 'Mundur lurus memudahkan lawan membaca jarak dan melanjutkan serangan.',
                        'fokus_latihan' => 'Latih langkah menyamping dan reset posisi guard dengan cepat.',
                        'risiko' => 'Terdesak ke tepi arena dan kehilangan inisiatif serangan.',
                        'nilai_teknik' => 71,
                        'nilai_step' => 71.5,
                    ],
                ],
                'swot' => [
                    'strengths' => "Penguasaan teknik dasar {$disciplineName} sudah terlihat rapi serta kontrol jarak pada fase awal ronde terjaga baik.",
                    'weaknesses' => 'Pemulihan posisi bertahan setelah menyerang masih agak terlambat dan keseimbangan tubuh saat ditekan perlu diperkuat.',
                    'opportunities' => 'Memiliki ruang besar untuk meningkatkan ketepatan waktu (timing), variasi sudut serangan, dan transisi bertahan ke menyerang.',
                    'threats' => 'Jika kelelahan meningkat di akhir ronde, penurunan guard dan langkah mundur lurus dapat memicu serangan balasan lawan.',
                ],
            ],
            'opponent' => [
                'scores' => [
                    'teknik' => 78.0,
                    'step' => 77.5,
                    'cardio' => 77.5,
                    'keseimbangan' => 78.0,
                    'kecepatan' => 79.0,
                    'pertahanan' => 75.5,
                    'klip_bagus' => 2,
                    'klip_kurang' => 2,
                ],
                'summary' => [
                    'kesimpulan' => "Lawan memiliki agresivitas cukup baik di {$disciplineName}, namun celah pertahanan saat transisi serangan masih terlihat.",
                    'kelebihan' => 'Inisiatif menyerang dan tekanan langkah maju cukup konsisten.',
                    'kekurangan' => 'Pertahanan terbuka saat serangan awal gagal mengenai sasaran.',
                    'rekomendasi' => 'Manfaatkan jeda transisi lawan untuk melakukan serangan balik terarah.',
                    'ringkasan_taktik' => "Analisis Lawan {$disciplineName} ({$levelLabel}): lawan agresif di awal ronde tetapi cenderung kehilangan rapatnya guard saat ditekan balik.",
                ],
                'poin_positif' => [
                    [
                        'round' => 1,
                        'title' => 'Tekanan Awal Ronde yang Agresif',
                        'time_label' => 'Ronde 1 · Menit 0:24 (Detik 24)',
                        'seconds' => 24,
                        'description' => 'Lawan berani mengambil inisiatif maju di awal ronde.',
                        'alasan' => 'Kecepatan langkah awal cukup baik.',
                        'dampak' => 'Memaksa pertahanan tetap waspada sejak detik awal.',
                        'nilai_teknik' => 82,
                        'nilai_step' => 81,
                    ],
                    [
                        'round' => 1,
                        'title' => 'Serangan Susulan Jarak Menengah',
                        'time_label' => 'Ronde 1 · Menit 1:12 (Detik 72)',
                        'seconds' => 72,
                        'description' => 'Lawan mencoba melepaskan serangan susulan saat jarak menutup.',
                        'alasan' => 'Membaca jeda gerakan setelah pertukaran teknik.',
                        'dampak' => 'Berpotensi mencuri poin jika guard tidak rapat.',
                        'nilai_teknik' => 80.5,
                        'nilai_step' => 79.5,
                    ],
                ],
                'perlu_diperbaiki' => [
                    [
                        'round' => 1,
                        'title' => 'Guard Terbuka Setelah Serangan Melenceng',
                        'time_label' => 'Ronde 1 · Menit 0:42 (Detik 42)',
                        'seconds' => 42,
                        'description' => 'Ketika serangan meleset, lawan terlambat mengembalikan posisi bertahan.',
                        'mengapa' => 'Membuka ruang serangan balik yang sangat jelas.',
                        'fokus_latihan' => 'Percepat pemulihan posisi guard setelah setiap serangan.',
                        'risiko' => 'Rentan terkena counter cepat.',
                        'nilai_teknik' => 69,
                        'nilai_step' => 70,
                    ],
                    [
                        'round' => 1,
                        'title' => 'Keseimbangan Kurang Stabil Saat Berbalik Arah',
                        'time_label' => 'Ronde 1 · Menit 1:30 (Detik 90)',
                        'seconds' => 90,
                        'description' => 'Saat dipaksa mengubah arah, langkah kaki lawan sedikit tersilang.',
                        'mengapa' => 'Mengurangi stabilitas saat menerima tekanan balik.',
                        'fokus_latihan' => 'Jaga jarak kaki tetap proporsional saat bergeser.',
                        'risiko' => 'Mudah kehilangan momentum dan posisi.',
                        'nilai_teknik' => 70,
                        'nilai_step' => 69,
                    ],
                ],
                'swot' => [
                    'strengths' => 'Inisiatif menyerang dan tekanan maju cukup aktif.',
                    'weaknesses' => 'Pemulihan guard lambat dan langkah menyamping kurang stabil.',
                    'opportunities' => 'Dapat menekan jika lawan terlalu pasif bertahan.',
                    'threats' => 'Rentan terhadap serangan balik saat transisi.',
                ],
            ],
        ];
    }
}
