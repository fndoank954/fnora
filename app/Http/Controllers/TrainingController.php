<?php

namespace App\Http\Controllers;

use App\Models\CoachingRelation;
use App\Models\TrainingCompletion;
use App\Models\TrainingProgram;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    private const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    private const TIME_SLOTS = ['Pagi', 'Siang', 'Sore', 'Malam'];

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'pelatih') {
            $programs = TrainingProgram::with([
                'athletes',
                'sessions.completions',
            ])
                ->where('owner_id', $user->id)
                ->where('type', 'coach')
                ->latest()
                ->get();

            $approvedAthletes = CoachingRelation::with('athlete')
                ->where('coach_id', $user->id)
                ->where('status', 'approved')
                ->get()
                ->pluck('athlete')
                ->filter()
                ->values();

            return view('coach.training.index', [
                'programs' => $programs,
                'approvedAthletes' => $approvedAthletes,
                'days' => self::DAYS,
                'timeSlots' => self::TIME_SLOTS,
            ]);
        }

        // ATLET VIEW
        $coachPrograms = TrainingProgram::with([
            'owner',
            'sessions.completions' => fn ($q) => $q->where('athlete_id', $user->id),
        ])
            ->where('type', 'coach')
            ->whereHas('athletes', fn ($q) => $q->where('users.id', $user->id))
            ->latest()
            ->get();

        $coachSessions = $coachPrograms->flatMap(function ($program) {
            return $program->sessions->map(function ($session) use ($program) {
                $session->setRelation('program', $program);
                return $session;
            });
        })->sortBy(fn ($s) => array_search($s->day_name, self::DAYS, true))->values();

        $mandiriProgram = TrainingProgram::firstOrCreate(
            ['owner_id' => $user->id, 'type' => 'mandiri'],
            ['title' => 'Jadwal Latihan Mandiri', 'notes' => 'Jadwal latihan pribadi atlet']
        );

        $mandiriSessions = TrainingSession::with([
            'completions' => fn ($q) => $q->where('athlete_id', $user->id),
        ])
            ->where('training_program_id', $mandiriProgram->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->sortBy(fn ($s) => array_search($s->day_name, self::DAYS, true))
            ->values();

        return view('atlet.training.index', [
            'user' => $user,
            'coachSessions' => $coachSessions,
            'mandiriSessions' => $mandiriSessions,
            'days' => self::DAYS,
            'timeSlots' => self::TIME_SLOTS,
        ]);
    }

    // COACH: Buat Program
    public function storeProgram(Request $request)
    {
        $user = $request->user();
        abort_if($user->role !== 'pelatih', 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'athlete_ids' => ['required', 'array', 'min:1'],
            'athlete_ids.*' => ['integer', 'exists:users,id'],
        ], [
            'title.required' => 'Judul program wajib diisi.',
            'athlete_ids.required' => 'Pilih minimal satu atlet binaan.',
        ]);

        $allowedIds = CoachingRelation::where('coach_id', $user->id)
            ->where('status', 'approved')
            ->whereIn('athlete_id', $validated['athlete_ids'])
            ->pluck('athlete_id')
            ->all();

        $program = TrainingProgram::create([
            'owner_id' => $user->id,
            'type' => 'coach',
            'title' => trim($validated['title']),
            'notes' => $validated['notes'] ? trim($validated['notes']) : null,
        ]);

        $program->athletes()->sync($allowedIds);

        return back()->with('success', 'Program jadwal latihan berhasil dibuat.');
    }

    // COACH: Update Program
    public function updateProgram(Request $request, TrainingProgram $program)
    {
        $user = $request->user();
        abort_unless($user->role === 'pelatih' && $program->owner_id === $user->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'athlete_ids' => ['required', 'array', 'min:1'],
            'athlete_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $allowedIds = CoachingRelation::where('coach_id', $user->id)
            ->where('status', 'approved')
            ->whereIn('athlete_id', $validated['athlete_ids'])
            ->pluck('athlete_id')
            ->all();

        $program->update([
            'title' => trim($validated['title']),
            'notes' => $validated['notes'] ? trim($validated['notes']) : null,
        ]);

        $program->athletes()->sync($allowedIds);

        return back()->with('success', 'Program jadwal latihan berhasil diperbarui.');
    }

    // COACH: Hapus Program
    public function destroyProgram(Request $request, TrainingProgram $program)
    {
        $user = $request->user();
        abort_unless($user->role === 'pelatih' && $program->owner_id === $user->id, 403);

        $program->delete();

        return back()->with('success', 'Program jadwal latihan berhasil dihapus.');
    }

    // COACH: Tambah Sesi ke Program
    public function storeSession(Request $request, TrainingProgram $program)
    {
        $user = $request->user();
        abort_unless($user->role === 'pelatih' && $program->owner_id === $user->id, 403);

        $validated = $request->validate([
            'day_name' => ['required', 'in:' . implode(',', self::DAYS)],
            'time_slot' => ['required', 'in:' . implode(',', self::TIME_SLOTS)],
            'exercise_name' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ]);

        $maxOrder = (int) $program->sessions()->max('sort_order');

        $program->sessions()->create([
            'day_name' => $validated['day_name'],
            'time_slot' => $validated['time_slot'],
            'exercise_name' => trim($validated['exercise_name']),
            'instructions' => $validated['instructions'] ? trim($validated['instructions']) : null,
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Sesi latihan berhasil ditambahkan.');
    }

    // COACH: Update Sesi
    public function updateSession(Request $request, TrainingSession $session)
    {
        $user = $request->user();
        abort_unless($user->role === 'pelatih' && $session->program->owner_id === $user->id, 403);

        $validated = $request->validate([
            'day_name' => ['required', 'in:' . implode(',', self::DAYS)],
            'time_slot' => ['required', 'in:' . implode(',', self::TIME_SLOTS)],
            'exercise_name' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ]);

        $session->update([
            'day_name' => $validated['day_name'],
            'time_slot' => $validated['time_slot'],
            'exercise_name' => trim($validated['exercise_name']),
            'instructions' => $validated['instructions'] ? trim($validated['instructions']) : null,
        ]);

        return back()->with('success', 'Sesi latihan berhasil diperbarui.');
    }

    // COACH: Pindah urutan sesi
    public function moveSession(Request $request, TrainingSession $session)
    {
        $user = $request->user();
        abort_unless($user->role === 'pelatih' && $session->program->owner_id === $user->id, 403);

        $direction = $request->input('direction', 'up');
        $siblings = $session->program->sessions()->get()->values();
        $index = $siblings->search(fn ($item) => $item->id === $session->id);

        if ($index !== false) {
            $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;
            if ($siblings->has($swapIndex)) {
                $other = $siblings[$swapIndex];
                $tempOrder = $session->sort_order;
                $session->update(['sort_order' => $other->sort_order]);
                $other->update(['sort_order' => $tempOrder]);
            }
        }

        return back();
    }

    // COACH: Hapus Sesi
    public function destroySession(Request $request, TrainingSession $session)
    {
        $user = $request->user();
        abort_unless($user->role === 'pelatih' && $session->program->owner_id === $user->id, 403);

        $session->delete();

        return back()->with('success', 'Sesi latihan berhasil dihapus.');
    }

    // ATLET: Tambah Jadwal Mandiri
    public function storeMandiri(Request $request)
    {
        $user = $request->user();
        abort_if($user->role !== 'atlet', 403);

        $validated = $request->validate([
            'day_name' => ['required', 'in:' . implode(',', self::DAYS)],
            'time_slot' => ['required', 'in:' . implode(',', self::TIME_SLOTS)],
            'exercise_name' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ]);

        $program = TrainingProgram::firstOrCreate(
            ['owner_id' => $user->id, 'type' => 'mandiri'],
            ['title' => 'Jadwal Latihan Mandiri', 'notes' => 'Jadwal latihan pribadi atlet']
        );

        $maxOrder = (int) $program->sessions()->max('sort_order');

        $program->sessions()->create([
            'day_name' => $validated['day_name'],
            'time_slot' => $validated['time_slot'],
            'exercise_name' => trim($validated['exercise_name']),
            'instructions' => $validated['instructions'] ? trim($validated['instructions']) : null,
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Jadwal latihan mandiri berhasil ditambahkan.');
    }

    // ATLET: Edit Jadwal Mandiri
    public function updateMandiri(Request $request, TrainingSession $session)
    {
        $user = $request->user();
        abort_unless(
            $user->role === 'atlet'
            && $session->program->owner_id === $user->id
            && $session->program->type === 'mandiri',
            403
        );

        $validated = $request->validate([
            'day_name' => ['required', 'in:' . implode(',', self::DAYS)],
            'time_slot' => ['required', 'in:' . implode(',', self::TIME_SLOTS)],
            'exercise_name' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ]);

        $session->update([
            'day_name' => $validated['day_name'],
            'time_slot' => $validated['time_slot'],
            'exercise_name' => trim($validated['exercise_name']),
            'instructions' => $validated['instructions'] ? trim($validated['instructions']) : null,
        ]);

        return back()->with('success', 'Jadwal latihan mandiri berhasil diperbarui.');
    }

    // ATLET: Hapus Jadwal Mandiri
    public function destroyMandiri(Request $request, TrainingSession $session)
    {
        $user = $request->user();
        abort_unless(
            $user->role === 'atlet'
            && $session->program->owner_id === $user->id
            && $session->program->type === 'mandiri',
            403
        );

        $session->delete();

        return back()->with('success', 'Jadwal latihan mandiri berhasil dihapus.');
    }

    // ATLET: Toggle Ceklis Selesai
    public function toggleCompletion(Request $request, TrainingSession $session)
    {
        $user = $request->user();
        abort_if($user->role !== 'atlet', 403);

        $completion = TrainingCompletion::firstOrNew([
            'training_session_id' => $session->id,
            'athlete_id' => $user->id,
        ]);

        $nextState = !$completion->is_completed;
        $completion->is_completed = $nextState;
        $completion->completed_at = $nextState ? now() : null;
        $completion->save();

        return back();
    }
}
