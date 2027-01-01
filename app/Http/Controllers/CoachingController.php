<?php

namespace App\Http\Controllers;

use App\Models\CoachingRelation;
use App\Models\User;
use Illuminate\Http\Request;

class CoachingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'pelatih') {
            $relations = CoachingRelation::with('athlete')
                ->where('coach_id', $user->id)
                ->latest()
                ->get();

            $activeCount = $relations->where('status', 'approved')->count();

            $existingAthleteIds = $relations->pluck('athlete_id')->all();

            $availableAthletes = User::where('role', 'atlet')
                ->where('is_active', true)
                ->whereNotIn('id', $existingAthleteIds)
                ->orderBy('name')
                ->get();

            return view('coaching.index', [
                'user' => $user,
                'relations' => $relations,
                'candidates' => $availableAthletes,
                'activeCount' => $activeCount,
            ]);
        }

        $relations = CoachingRelation::with('coach')
            ->where('athlete_id', $user->id)
            ->latest()
            ->get();

        $existingCoachIds = $relations->pluck('coach_id')->all();

        $availableCoaches = User::where('role', 'pelatih')
            ->where('is_active', true)
            ->whereNotIn('id', $existingCoachIds)
            ->orderBy('name')
            ->get();

        return view('coaching.index', [
            'user' => $user,
            'relations' => $relations,
            'candidates' => $availableCoaches,
            'activeCount' => $relations->where('status', 'approved')->count(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'target_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'target_id.required' => 'Silakan pilih terlebih dahulu.',
        ]);

        if ($user->role === 'pelatih') {
            if ($user->max_athletes === null) {
                return back()->with('error', 'Harus mengisi dulu batas kapasitasnya sebelum mengajukan atlet.');
            }

            $athlete = User::where('role', 'atlet')->where('is_active', true)->findOrFail($validated['target_id']);
            $coachId = $user->id;
            $athleteId = $athlete->id;

            if ($user->max_athletes !== null) {
                $currentActive = CoachingRelation::where('coach_id', $coachId)->where('status', 'approved')->count();
                if ($currentActive >= $user->max_athletes) {
                    return back()->with('error', 'Kapasitas atlet binaan Anda sudah penuh.');
                }
            }
        } else {
            $coach = User::where('role', 'pelatih')->where('is_active', true)->findOrFail($validated['target_id']);
            $coachId = $coach->id;
            $athleteId = $user->id;

            if ($coach->max_athletes !== null) {
                $currentActive = CoachingRelation::where('coach_id', $coachId)->where('status', 'approved')->count();
                if ($currentActive >= $coach->max_athletes) {
                    return back()->with('error', 'Kapasitas atlet binaan coach tersebut sudah penuh.');
                }
            }
        }

        $existing = CoachingRelation::where('athlete_id', $athleteId)
            ->where('coach_id', $coachId)
            ->first();

        if ($existing) {
            if ($existing->status === 'rejected') {
                $existing->update([
                    'initiated_by' => $user->role,
                    'status' => 'pending',
                ]);

                return back()->with('success', 'Pengajuan pembinaan berhasil dikirim ulang.');
            }

            return back()->with('error', 'Hubungan pembinaan sudah ada.');
        }

        CoachingRelation::create([
            'athlete_id' => $athleteId,
            'coach_id' => $coachId,
            'initiated_by' => $user->role,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan pembinaan berhasil dikirim.');
    }

    public function approve(Request $request, CoachingRelation $relation)
    {
        $user = $request->user();
        $this->authorizeParticipant($user, $relation);

        if ($relation->initiated_by === $user->role) {
            return back()->with('error', 'Menunggu persetujuan pihak lain.');
        }

        $coach = $relation->coach;
        if ($coach && $coach->max_athletes !== null) {
            $currentActive = CoachingRelation::where('coach_id', $coach->id)->where('status', 'approved')->count();
            if ($currentActive >= $coach->max_athletes) {
                return back()->with('error', 'Kapasitas atlet binaan coach sudah mencapai batas maksimal.');
            }
        }

        $relation->update(['status' => 'approved']);

        return back()->with('success', 'Hubungan pembinaan disetujui.');
    }

    public function reject(Request $request, CoachingRelation $relation)
    {
        $user = $request->user();
        $this->authorizeParticipant($user, $relation);

        $relation->update(['status' => 'rejected']);

        return back()->with('success', 'Pengajuan pembinaan ditolak.');
    }

    public function destroy(Request $request, CoachingRelation $relation)
    {
        $user = $request->user();
        $this->authorizeParticipant($user, $relation);

        $relation->delete();

        return back()->with('success', 'Hubungan pembinaan berhasil diputus.');
    }

    public function updateCapacity(Request $request)
    {
        $user = $request->user();
        abort_if($user->role !== 'pelatih', 403);

        $validated = $request->validate([
            'max_athletes' => ['required', 'integer', 'min:0', 'max:500'],
        ], [
            'max_athletes.required' => 'Batas kapasitas atlet binaan wajib diisi terlebih dahulu.',
            'max_athletes.integer' => 'Batas kapasitas harus berupa angka.',
            'max_athletes.min' => 'Batas kapasitas minimal 0.',
        ]);

        $user->update([
            'max_athletes' => $validated['max_athletes'],
        ]);

        return back()->with('success', 'Batas kapasitas atlet binaan berhasil disimpan.');
    }

    private function authorizeParticipant(User $user, CoachingRelation $relation): void
    {
        $isOwner = ($user->role === 'pelatih' && $relation->coach_id === $user->id)
            || ($user->role === 'atlet' && $relation->athlete_id === $user->id);

        abort_unless($isOwner, 403);
    }
}
