<?php

namespace App\Http\Controllers;

use App\Models\CoachingRelation;
use App\Models\MartialArtsMatch;
use App\Models\MatchAnalysis;
use Illuminate\Http\Request;

class AthleteController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $totalPertandingan = MartialArtsMatch::where('owner_id', $user->id)->count();
        $totalAnalisis = MatchAnalysis::where('user_id', $user->id)->count();
        $totalCoach = CoachingRelation::where('athlete_id', $user->id)
            ->where('status', 'approved')
            ->count();

        return view('atlet.dashboard', [
            'user' => $user,
            'totalPertandingan' => $totalPertandingan,
            'totalAnalisis' => $totalAnalisis,
            'totalMenang' => $totalCoach,
            'totalKalah' => 0,
        ]);
    }
}
