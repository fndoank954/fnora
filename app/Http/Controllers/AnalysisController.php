<?php

namespace App\Http\Controllers;

use App\Models\MartialArtsMatch;
use App\Models\MatchAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AnalysisController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->getAuthIdentifier();

        // Daftar pertandingan yang sudah memiliki video.
        $matches = MartialArtsMatch::with([
            'participants',
            'rounds.videos',
        ])
            ->where('owner_id', $userId)
            ->whereHas('rounds', function ($query) {
                $query->whereHas('videos');
            })
            ->latest()
            ->paginate(10, ['*'], 'matches_page');

        $totalVideo = $matches->getCollection()->sum(
            fn ($match) => $match->rounds->sum(
                fn ($round) => $round->videos->count()
            )
        );

        // Riwayat permintaan analisis milik atlet yang sedang login.
        $analyses = MatchAnalysis::with('match')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10, ['*'], 'analyses_page');

        $totalAnalyses = MatchAnalysis::where('user_id', $userId)->count();

        return view('atlet.analysis.index', compact(
            'matches',
            'totalVideo',
            'analyses',
            'totalAnalyses'
        ));
    }

    public function show(Request $request, int $id)
    {
        $match = MartialArtsMatch::with([
            'participants',
            'rounds.videos',
        ])
            ->where('owner_id', $request->user()->getAuthIdentifier())
            ->findOrFail($id);

        $totalVideo = $match->rounds->sum(
            fn ($round) => $round->videos->count()
        );

        if ($totalVideo < 1) {
            return redirect()
                ->route('analysis.index')
                ->withErrors([
                    'analysis' => 'Pertandingan belum memiliki video.',
                ]);
        }

        return view('atlet.analysis.setup', compact('match'));
    }

    public function store(Request $request, int $id)
    {
        $match = MartialArtsMatch::where(
            'owner_id',
            $request->user()->getAuthIdentifier()
        )->findOrFail($id);

        $validated = $request->validate([
            'participant_ids' => ['required', 'array', 'min:1', 'max:2'],
            'participant_ids.*' => ['required', 'integer', 'distinct'],
            'video_ids' => ['required', 'array', 'min:1'],
            'video_ids.*' => ['required', 'integer', 'distinct'],
            'skill_level' => [
                'required',
                'in:pemula,menengah,profesional',
            ],
        ]);

        $participantIds = $match->participants()
            ->whereIn('id', $validated['participant_ids'])
            ->pluck('id')
            ->map(fn ($value) => (int) $value)
            ->all();

        if (count($participantIds) !== count($validated['participant_ids'])) {
            throw ValidationException::withMessages([
                'participant_ids' =>
                    'Peserta yang dipilih tidak sesuai dengan pertandingan.',
            ]);
        }

        $videoIds = $match->rounds()
            ->with('videos')
            ->get()
            ->flatMap(fn ($round) => $round->videos->pluck('id'))
            ->map(fn ($value) => (int) $value)
            ->all();

        $selectedVideoIds = array_map(
            'intval',
            $validated['video_ids']
        );

        if (count(array_diff($selectedVideoIds, $videoIds)) > 0) {
            throw ValidationException::withMessages([
                'video_ids' =>
                    'Video yang dipilih tidak sesuai dengan pertandingan.',
            ]);
        }

        $analysis = DB::transaction(function () use (
            $request,
            $match,
            $participantIds,
            $selectedVideoIds,
            $validated
        ) {
            return MatchAnalysis::create([
                'match_id' => $match->id,
                'user_id' => $request->user()->id,
                'selected_participant_ids' => $participantIds,
                'selected_video_ids' => $selectedVideoIds,
                'skill_level' => $validated['skill_level'],
                'status' => 'menunggu_mesin_ai',
            ]);
        });

        return redirect()
            ->route('analysis.result', $analysis->id)
            ->with(
                'success',
                'Permintaan analisis berhasil disimpan.'
            );
    }

    // Halaman hasil dan status satu permintaan analisis.
    public function result(Request $request, int $id)
    {
        $analysis = MatchAnalysis::with([
            'match.participants',
            'match.rounds.videos',
        ])
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->findOrFail($id);

        $selectedParticipantIds = $analysis->selected_participant_ids ?? [];
        $selectedVideoIds = $analysis->selected_video_ids ?? [];

        $selectedParticipants = $analysis->match->participants
            ->whereIn('id', $selectedParticipantIds);

        $selectedVideos = $analysis->match->rounds
            ->flatMap(fn ($round) => $round->videos)
            ->whereIn('id', $selectedVideoIds);

        return view('atlet.analysis.result', compact(
            'analysis',
            'selectedParticipants',
            'selectedVideos'
        ));
    }

    // Menampilkan video pertandingan.
    public function video(
        Request $request,
        int $matchId,
        int $videoId
    ) {
        $match = MartialArtsMatch::where(
            'owner_id',
            $request->user()->getAuthIdentifier()
        )->findOrFail($matchId);

        $video = $match->rounds()
            ->with('videos')
            ->get()
            ->flatMap(fn ($round) => $round->videos)
            ->firstWhere('id', $videoId);

        abort_if(!$video, 404);

        $disk = Storage::disk($video->disk);

        abort_unless(
            $disk->exists($video->file_path),
            404
        );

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
                'Content-Type' => $video->video_mime
                    ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="' .
                    addslashes($video->original_filename) . '"',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
}
