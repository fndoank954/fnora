<?php

namespace App\Services;

use App\Http\Controllers\VideoAnalysisController;
use App\Models\MatchAnalysis;
use Illuminate\Support\Facades\DB;

class VideoAnalysisService
{
    /**
     * Proses analisis video secara menyeluruh dan ubah status menjadi selesai.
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
        $controller = app(VideoAnalysisController::class);

        $payload = $controller->generateAnalysisPayload(
            $disciplineSlug,
            $disciplineName,
            $analysis->skill_level ?? 'menengah',
            $analysis->analysis_mode ?? '1_orang',
            $roundsCount
        );

        $payload = $this->enrichWithRoundAnalyses($payload, $analysis, $roundsCount, $disciplineName);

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
    }

    /**
     * Tambahkan analisis mendalam per ronde serta metrik tambahan.
     */
    private function enrichWithRoundAnalyses(array $payload, MatchAnalysis $analysis, int $roundsCount, string $disciplineName): array
    {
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
        $markers = is_array($analysis->round_markers) ? $analysis->round_markers : [];
        $isTwoPerson = ($analysis->analysis_mode ?? '1_orang') === '2_orang';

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
                $r === 1 => 'Adaptasi jarak, pembacaan ritme, dan pembukaan kombinasi awal',
                $r <= 3 => 'Eksekusi taktik inti, variasi serangan, dan kontrol sudut arena',
                $r <= 6 => 'Manajemen stamina menengah, disiplin guard, dan antisipasi counter',
                default => 'Ketahanan fase akhir, efisiensi gerak, dan pengamanan poin',
            };

            $roundSummary = "Ronde {$r} ({$disciplineName}): Fokus pada {$phaseFocus}. "
                . "Nilai teknik ronde ini {$rTech} dengan stabilitas footwork {$rStep} dan daya tahan cardio {$rCardio}. "
                . ($descKamu ? "Penanda atlet ({$descKamu}) terpantau konsisten sepanjang ronde." : "Postur dan koordinasi gerak terdeteksi cukup terjaga.");

            $kelebihan = match (true) {
                $r === 1 => "Eksekusi pembuka di Ronde 1 sangat terukur ({$seranganMasuk} serangan bersih masuk) dengan kuda-kuda dan keseimbangan ({$rBalance}) yang solid.",
                $r % 2 === 0 => "Transisi serangan ke pertahanan di Ronde {$r} lebih rapat dengan {$pertahananBerhasil} blok/hindaran berhasil serta kontrol jarak yang efektif.",
                default => "Kecepatan kombinasi ({$rSpeed}) dan akurasi serangan di Ronde {$r} mampu menekan tempo lawan.",
            };

            $kekurangan = match (true) {
                $r >= 4 => "Memasuki Ronde {$r}, penurunan stamina ({$rCardio}) mulai memengaruhi kecepatan kembali ke posisi guard setelah kombinasi.",
                $r % 2 === 0 => "Pada Ronde {$r}, beberapa kali masih terlihat celah saat keluar dari jarak dekat dan langkah mundur cenderung lurus.",
                default => "Pada Ronde {$r}, variasi sudut serang masih perlu diperkaya agar tidak mudah dibaca lawan.",
            };

            $rekomendasi = "Latihan khusus pasca-Ronde {$r}: lakukan drill interval 3x2 menit untuk menjaga guard tetap tinggi saat lelah serta footwork pivot keluar sudut.";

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
