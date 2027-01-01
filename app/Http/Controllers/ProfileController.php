<?php

namespace App\Http\Controllers;

use App\Models\CoachingRelation;
use App\Models\MatchAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'pelatih') {
            $activePartners = CoachingRelation::where('coach_id', $user->id)
                ->where('status', 'approved')
                ->count();
            $totalAnalyses = 0;
        } else {
            $activePartners = CoachingRelation::where('athlete_id', $user->id)
                ->where('status', 'approved')
                ->count();
            $totalAnalyses = MatchAnalysis::where('user_id', $user->id)->count();
        }

        return view('profile.edit', compact('user', 'activePartners', 'totalAnalyses'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'min:4',
                'max:30',
                'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'theme' => ['nullable', 'in:light,dark'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'username' => Str::lower(trim($validated['username'])),
            'email' => trim($validated['email']),
            'theme' => $validated['theme'] ?? ($user->theme ?: 'light'),
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateTheme(Request $request)
    {
        $validated = $request->validate([
            'theme' => ['required', 'in:light,dark'],
        ]);

        $request->user()->update([
            'theme' => $validated['theme'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['theme' => $validated['theme']]);
        }

        return back()->with('success', 'Tampilan tema berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return back()->with('success_password', 'Password berhasil diperbarui.');
    }
}
