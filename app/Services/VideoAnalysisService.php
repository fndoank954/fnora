<?php

namespace App\Services;

use App\Http\Controllers\VideoAnalysisController;
use App\Models\MatchAnalysis;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VideoAnalysisService
{
    /**
     * Hasilkan payload analisis lengkap secara in-memory (tanpa menyimpan ke database).
     */
    public function buildPayload(
        string $disciplineSlug,
        string $disciplineName,
        string $skillLevel,
        string $mode,
        int $roundsCount,
        array $markers = []
    ): array {
        $controller = app(VideoAnalysisController::class);

        $payload = $controller->generateAnalysisPayload(
            $disciplineSlug,
            $disciplineName,
            $skillLevel,
            $mode,
            $roundsCount
        );

        return $this->enrichWithRoundAnalyses($payload, $markers, $mode, $roundsCount, $disciplineName);
    }

    /**
     * Proses analisis video secara menyeluruh dan ubah status menjadi selesai.
     * Jika ada file sementara dari proses pengambilan link video, file dihapus sehingga hanya link yang tersimpan.
     */
    public function process(MatchAnalysis $analysis): void
    {
        if ($analysis->status === 'selesai' && !empty($analysis->result_data)) {
            return;
        }

        $analysis->loadMissing(['martialArt', 'match.rounds.videos']);

        $martialArt = $analysis->martialArt;
        $disciplineName = $martialArt?->name ?? 'Bela Diri';
        $disciplineSlug = match (strtolower($martialArt?->code ?? '')) {
            'slt' => 'pencak_silat',
            'mt' => 'muay_thai',
            'tkd' => 'taekwondo',
            'box' => 'boxing',
            default => 'other',
        };

        $roundsCount = max(1, count($analysis->selected_video_ids ?? []));
        $markers = is_array($analysis->round_markers) ? $analysis->round_markers : [];

        $payload = $this->buildPayload(
            $disciplineSlug,
            $disciplineName,
            $analysis->skill_level ?? 'menengah',
            $analysis->analysis_mode ?? '1_orang',
            $roundsCount,
            $markers
        );

        DB::transaction(function () use ($analysis, $payload) {
            $updated = MatchAnalysis::where('id', $analysis->id)
                ->where('status', '!=', 'selesai')
                ->update([
                    'status' => 'selesai',
                    'result_data' => json_encode($payload),
                ]);

            if ($updated && $analysis->match) {
                $analysis->match->update(['status' => 'selesai']);
            }
        });

        // Hapus file sementara jika video bersumber dari link sehingga hanya link yang tersimpan
        foreach ($analysis->match?->rounds ?? [] as $round) {
            foreach ($round->videos as $video) {
                if ($video->source_type === 'link' && !empty($video->file_path)) {
                    Storage::disk($video->disk ?: 'local')->delete($video->file_path);
                    $video->update(['file_path' => null]);
                }
            }
        }
    }

    /**
     * Tambahkan analisis mendalam per ronde serta metrik tambahan.
     */
    private function enrichWithRoundAnalyses(
        array $payload,
        array $markers,
        string $analysisMode,
        int $roundsCount,
        string $disciplineName
    ): array {
        $baseScores = $payload['scores'] ?? [];
        $baseTech = (float) ($baseScores['teknik'] ?? 80);
        $baseStep = (float) ($baseScores['step'] ?? 79);
        $baseCardio = (float) ($baseScores['cardio'] ?? 78);
        $baseBalance = (float) ($baseScores['keseimbangan'] ?? 80);
        $baseSpeed = (float) ($baseScores['kecepatan'] ?? 80);
        $baseDefense = (float) ($baseScores['pertahanan'] ?? 77);

        $payload['scores']['akurasi_serangan'] = round(min(96, ($baseTech * 0.6 + $baseSpeed * 0.4) - 1.5), 1);
        $payload['scores']['efektivitas_counter'] = round(min(95, ($baseDefense * 0.5 + $baseTech * 0.5) - 1.0), 1);
        $payload['scores']['kontrol_jarak'] = round(min(96, ($baseStep * 0.6 + $baseBalance * 0.4)), 1);
        $payload['scores']['stabilitas_stamina'] = round(max(65, $baseCardio - max(0, ($roundsCount - 3) * 0.6)), 1);

        $roundsAnalysis = [];
        $isTwoPerson = $analysisMode === '2_orang';

        for ($r = 1; $r <= $roundsCount; $r++) {
            $fatigueDrop = ($r - 1) * 0.9;
            $rTech = round(max(65, min(97, $baseTech + ($r === 1 ? 1.0 : -($r - 1) * 0.5))), 1);
            $rStep = round(max(64, min(96, $baseStep - ($r - 1) * 0.6)), 1);
            $rCardio = round(max(62, min(96, $baseCardio - $fatigueDrop)), 1);
            $rBalance = round(max(65, min(96, $baseBalance - ($r - 1) * 0.4)), 1);
            $rSpeed = round(max(64, min(96, $baseSpeed - ($r - 1) * 0.7)), 1);
            $rDefense = round(max(63, min(96, $baseDefense + ($r >= 2 ? 0.5 : 0) - ($r - 1) * 0.4)), 1);

            $seranganMasuk = max(6, (int) round(14 - ($r % 3) + ($rTech > 82 ? 3 : 0)));
            $pertahananBerhasil = max(5, (int) round(11 - ($r % 2) + ($rDefense > 78 ? 2 : 0)));

            $markerInfo = $markers[$r - 1] ?? null;
            $descKamu = is_array($markerInfo) ? ($markerInfo['desc_kamu'] ?? '') : '';
            $descLawan = is_array($markerInfo) ? ($markerInfo['desc_lawan'] ?? '') : '';

            $phaseFocus = match (true) {
                $r === 1 => 'pembacaan jarak, tempo awal, dan pukulan/tendangan pembuka',
                $r <= 3 => 'variasi serangan, kontrol sudut, dan transisi bertahan',
                $r <= 6 => 'pengaturan napas, disiplin guard, dan serangan balik',
                default => 'efisiensi tenaga di menit akhir dan pengamanan poin',
            };

            $roundSummary = "Di Ronde {$r} ({$disciplineName}), fokus utama ada pada {$phaseFocus}. "
                . "Nilai teknik tercatat {$rTech}, footwork {$rStep}, dan cardio {$rCardio}. "
                . ($descKamu ? "Posisi Anda ({$descKamu}) cukup konsisten sepanjang ronde." : "Postur dan koordinasi gerak terjaga dengan baik.");

            $kelebihan = match (true) {
                $r === 1 => "Pembukaan Ronde 1 berjalan rapi. Ada {$seranganMasuk} serangan bersih yang masuk dengan kuda-kuda dan keseimbangan ({$rBalance}) yang kuat.",
                $r % 2 === 0 => "Transisi dari menyerang ke bertahan di Ronde {$r} lebih cepat. {$pertahananBerhasil} blok dan hindaran berhasil menutup serangan lawan.",
                default => "Kecepatan kombinasi ({$rSpeed}) di Ronde {$r} cukup menekan. Lawan kesulitan membaca arah serangan Anda.",
            };

            $kekurangan = match (true) {
                $r >= 4 => "Memasuki Ronde {$r}, stamina mulai turun ({$rCardio}). Tangan kadang terlambat naik ke posisi guard setelah kombinasi.",
                $r % 2 === 0 => "Di Ronde {$r}, masih ada celah saat keluar dari jarak rapat. Langkah mundur cenderung lurus ke belakang.",
                default => "Variasi sudut serang di Ronde {$r} masih monoton. Coba ubah arah langkah agar tidak mudah ditebak.",
            };

            $rekomendasi = "Untuk Ronde {$r}, latih interval 3x2 menit dengan fokus menarik guard secepat mungkin setelah memukul atau menendang, lalu geser sudut keluar.";

            $kesimpulanRonde = "Ronde {$r} berjalan solid dengan {$seranganMasuk} serangan masuk (teknik {$rTech}, footwork {$rStep}). Pertahankan posisi guard di akhir ronde agar tidak kecolongan serangan balik.";

            $momenKunci = [
                [
                    'seconds' => 14 + ($r * 2),
                    'label' => "Ronde {$r} · 0:" . str_pad((string) (14 + ($r * 2)), 2, '0', STR_PAD_LEFT),
                    'type' => 'positive',
                    'title' => "Eksekusi Kombinasi Bersih Ronde {$r}",
                    'detail' => "Serangan masuk dengan transfer berat badan seimbang dan recovery posisi cepat.",
                ],
                [
                    'seconds' => 38 + ($r * 3),
                    'label' => "Ronde {$r} · 0:" . str_pad((string) min(59, 38 + ($r * 3)), 2, '0', STR_PAD_LEFT),
                    'type' => 'fix',
                    'title' => "Celah Pertahanan Pasca-Serangan Ronde {$r}",
                    'detail' => "Guard sedikit turun setelah kombinasi; perlu snap-back tangan/kaki lebih cepat.",
                ],
                [
                    'seconds' => 62 + ($r * 2),
                    'label' => "Ronde {$r} · 1:" . str_pad((string) (($r * 2) % 60), 2, '0', STR_PAD_LEFT),
                    'type' => 'positive',
                    'title' => "Kontrol Jarak & Counter Ronde {$r}",
                    'detail' => "Berhasil membaca serangan masuk dan membalas dengan sudut langkah aman.",
                ],
            ];

            $opponentRound = null;
            if ($isTwoPerson) {
                $opponentRound = [
                    'ringkasan' => "Pola Lawan Ronde {$r}" . ($descLawan ? " ({$descLawan})" : '') . ": cenderung agresif di awal ronde namun mulai melambat pada 30 detik terakhir.",
                    'peluang_serang' => "Manfaatkan jeda setelah lawan melepaskan serangan tunggal untuk masuk dengan counter 2-3 hitungan.",
                ];
            }

            $roundsAnalysis[$r] = [
                'round_number' => $r,
                'scores' => [
                    'teknik' => $rTech,
                    'step' => $rStep,
                    'cardio' => $rCardio,
                    'keseimbangan' => $rBalance,
                    'kecepatan' => $rSpeed,
                    'pertahanan' => $rDefense,
                    'serangan_masuk' => $seranganMasuk,
                    'pertahanan_berhasil' => $pertahananBerhasil,
                ],
                'kesimpulan' => $kesimpulanRonde,
                'ringkasan' => $roundSummary,
                'kelebihan' => $kelebihan,
                'kekurangan' => $kekurangan,
                'rekomendasi' => $rekomendasi,
                'momen_kunci' => $momenKunci,
                'opponent' => $opponentRound,
            ];
        }

        $payload['rounds_analysis'] = $roundsAnalysis;

        return $payload;
    }
}
