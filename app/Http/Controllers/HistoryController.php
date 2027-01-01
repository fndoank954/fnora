<?php

namespace App\Http\Controllers;

use App\Models\MartialArtsMatch;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $matches = MartialArtsMatch::with([
            'participants',
            'rounds.videos',
        ])
            ->where('owner_id', $request->user()->getAuthIdentifier())
            ->latest()
            ->paginate(10);

        return view('atlet.history.index', compact('matches'));
    }
}
