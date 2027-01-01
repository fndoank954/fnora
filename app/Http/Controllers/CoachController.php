<?php

namespace App\Http\Controllers;

use App\Models\CoachingRelation;
use App\Models\MatchAnalysis;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    public function dashboard(Request $request)
    {
        $coach = $request->user();

        $activeRelations = CoachingRelation::where('coach_id', $coach->id)
            ->where('status', 'approved')
            ->get();

        $athleteIds = $activeRelations->pluck('athlete_id');

        $pendingCount = CoachingRelation::where('coach_id', $coach->id)
            ->where('status', 'pending')
            ->count();

        $programCount = TrainingProgram::where('owner_id', $coach->id)
            ->where('type', 'coach')
            ->count();

        $analysisCount = MatchAnalysis::whereIn('user_id', $athleteIds)->count();

        return view('coach.dashboard', [
            'user' => $coach,
            'totalAtlet' => $activeRelations->count(),
            'pendingCount' => $pendingCount,
            'programCount' => $programCount,
            'analysisCount' => $analysisCount,
        ]);
    }
}
