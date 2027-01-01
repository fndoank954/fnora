<?php

namespace App\Http\Controllers;

use App\Models\MartialArtsMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class MatchController extends Controller
{
    
public function index(\Illuminate\Http\Request $request)
{
    $matches = \App\Models\MartialArtsMatch::with([
        'participants',
        'rounds.videos',
    ])
        ->where('owner_id', $request->user()->getAuthIdentifier())
        ->latest()
        ->paginate(10);

    return view('atlet.matches.index', compact('matches'));
}


    public function create()
    {
        return view('atlet.matches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'discipline' => [
                'required',
                Rule::in([
                    'pencak_silat',
                    'muay_thai',
                    'taekwondo',
                    'boxing',
                    'karate',
                    'other',
                ]),
            ],
            'match_date' => ['nullable', 'date'],
            'venue' => ['nullable', 'string', 'max:255'],

            'participant_count' => [
                'required',
                'integer',
                'min:2',
                'max:6',
            ],

            'participants' => [
                'required',
                'array',
                'min:2',
                'max:6',
            ],

            'participants.*.name' => [
                'required',
                'string',
                'max:100',
            ],

            'owner_participant' => [
                'required',
                'integer',
                'min:1',
                'max:6',
            ],

            'round_count' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],

            'rounds' => [
                'required',
                'array',
                'min:1',
                'max:12',
            ],

            'rounds.*.videos' => [
                'required',
                'array',
                'min:1',
                'max:10',
            ],

            'rounds.*.videos.*' => [
                'required',
                'file',
                'mimes:mp4,mov,avi,mkv',
                'max:512000',
            ],
        ], [
            'title.required' => 'Nama pertandingan wajib diisi.',
            'discipline.required' => 'Pilih cabang bela diri.',
            'participant_count.min' => 'Minimal harus ada 2 atlet.',
            'participants.*.name.required' => 'Nama setiap atlet wajib diisi.',
            'owner_participant.required' => 'Pilih atlet yang merupakan dirimu.',
            'round_count.min' => 'Minimal harus ada 1 ronde.',
            'rounds.*.videos.required' => 'Setiap ronde harus memiliki video.',
            'rounds.*.videos.*.mimes' =>
                'Video harus berformat MP4, MOV, AVI, atau MKV.',
            'rounds.*.videos.*.max' =>
                'Ukuran setiap video maksimal 500 MB.',
        ]);

        // Pastikan jumlah data peserta dan ronde sesuai pilihan.
        if (
            count($validated['participants']) !==
            (int) $validated['participant_count']
        ) {
            throw ValidationException::withMessages([
                'participants' => 'Jumlah nama atlet tidak sesuai pilihan.',
            ]);
        }

        if (
            count($validated['rounds']) !==
            (int) $validated['round_count']
        ) {
            throw ValidationException::withMessages([
                'rounds' => 'Jumlah ronde tidak sesuai pilihan.',
            ]);
        }

        $ownerNumber = (int) $validated['owner_participant'];

        if ($ownerNumber > count($validated['participants'])) {
            throw ValidationException::withMessages([
                'owner_participant' => 'Pilihan atlet milikmu tidak valid.',
            ]);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $ownerNumber,
                &$storedPaths
            ) {
                $match = MartialArtsMatch::create([
                    'owner_id' => $request->user()->id,
                    'title' => $validated['title'],
                    'discipline' => $validated['discipline'],
                    'match_date' => $validated['match_date'] ?? null,
                    'venue' => $validated['venue'] ?? null,

                    // Video sekarang disimpan per ronde.
                    'video_path' => null,
                    'original_filename' => null,
                    'video_mime' => null,
                    'video_size' => null,

                    'status' => 'uploaded',
                    'selected_corner' => null,
                ]);

                // Simpan semua peserta.
                foreach ($validated['participants'] as $index => $participant) {
                    $number = $index + 1;

                    $corner = match ($number) {
                        1 => 'red',
                        2 => 'blue',
                        default => 'participant_' . $number,
                    };

                    $isOwner = $number === $ownerNumber;

                    $match->participants()->create([
                        'participant_number' => $number,
                        'corner' => $corner,
                        'name' => $participant['name'],
                        'user_id' => $isOwner
                            ? $request->user()->id
                            : null,
                        'is_owner' => $isOwner,
                    ]);
                }

                // Simpan setiap ronde dan seluruh video di dalamnya.
                foreach ($validated['rounds'] as $roundIndex => $roundData) {
                    $round = $match->rounds()->create([
                        'round_number' => $roundIndex + 1,
                        'name' => 'Ronde ' . ($roundIndex + 1),
                        'status' => 'pending',
                    ]);

                    foreach ($roundData['videos'] as $videoIndex => $video) {
                        $path = $video->store('matches', 'local');

                        if (!$path) {
                            throw new \RuntimeException(
                                'Gagal menyimpan file video.'
                            );
                        }

                        $storedPaths[] = $path;

                        $round->videos()->create([
                            'video_order' => $videoIndex + 1,
                            'original_filename' =>
                                $video->getClientOriginalName(),
                            'file_path' => $path,
                            'disk' => 'local',
                            'video_mime' => $video->getMimeType(),
                            'video_size' => $video->getSize(),
                            'status' => 'uploaded',
                        ]);
                    }
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            report($exception);

            return back()
                ->withInput($request->except('rounds'))
                ->with(
                    'error',
                    'Pertandingan gagal disimpan. Periksa data dan coba kembali.'
                );
        }

        return redirect()
            ->route('matches.index')
            ->with('success', 'Pertandingan dan semua video berhasil disimpan.');
    }
}
