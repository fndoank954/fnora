<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // HALAMAN LOGIN ADMIN
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('admin.login');
    }

    // PROSES LOGIN ADMIN
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = strtolower(trim($request->login));

        if ($login !== 'fnaro0000@gmail.com') {
            return back()
                ->withErrors([
                    'login' => 'Hanya akun Admin utama yang diizinkan masuk.',
                ])
                ->onlyInput('login');
        }

        $user = User::where('email', 'fnaro0000@gmail.com')
            ->where('role', 'admin')
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'login' => 'Email, username, atau password Admin salah.',
                ])
                ->onlyInput('login');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    // DASHBOARD ADMIN
    public function dashboard()
    {
        $totalAtlet = User::where('role', 'atlet')->count();

        $totalPelatih = User::where('role', 'pelatih')->count();

        $totalPengguna = User::whereIn('role', ['atlet', 'pelatih'])->count();

        $penggunaTerbaru = User::whereIn('role', ['atlet', 'pelatih'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAtlet',
            'totalPelatih',
            'totalPengguna',
            'penggunaTerbaru'
        ));
    }

    // DAFTAR PENGGUNA
    public function users(Request $request)
    {
        $query = User::whereIn('role', ['atlet', 'pelatih']);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($request->role, ['atlet', 'pelatih'], true)) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    // HAPUS PENGGUNA
    public function deleteUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun Admin tidak boleh dihapus dari halaman ini.');
        }

        if (!in_array($user->role, ['atlet', 'pelatih'], true)) {
            return back()->with('error', 'Jenis akun tidak valid.');
        }

        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    // DATA ATLET
    public function athletes(Request $request)
    {
        $query = User::where('role', 'atlet')
            ->with(['coachingAsAthlete' => function ($q) {
                $q->where('status', 'approved')->with('coach');
            }]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $athletes = $query->latest()->paginate(10)->withQueryString();
        $totalAtlet = User::where('role', 'atlet')->count();

        return view('admin.athletes', compact('athletes', 'totalAtlet'));
    }

    // DATA COACH
    public function coaches(Request $request)
    {
        $query = User::where('role', 'pelatih')
            ->with(['coachingAsCoach' => function ($q) {
                $q->where('status', 'approved')->with('athlete');
            }]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $coaches = $query->latest()->paginate(10)->withQueryString();
        $totalCoach = User::where('role', 'pelatih')->count();

        return view('admin.coaches', compact('coaches', 'totalCoach'));
    }

    // AKTIF / NONAKTIFKAN USER
    public function toggleUserStatus(User $user)
    {
        if (!in_array($user->role, ['atlet', 'pelatih'], true)) {
            return back()->with('error', 'Status akun ini tidak dapat diubah.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$statusLabel}.");
    }

    // PROFIL ADMIN
    public function profile(Request $request)
    {
        $user = $request->user();
        $totalAtlet = User::where('role', 'atlet')->count();
        $totalPelatih = User::where('role', 'pelatih')->count();

        return view('admin.profile', compact('user', 'totalAtlet', 'totalPelatih'));
    }

    public function updateProfile(Request $request)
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

        return back()->with('success', 'Profil Admin dan tampilan berhasil disimpan.');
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

        return back()->with('success_password', 'Password Admin berhasil diperbarui.');
    }

    // LOGOUT ADMIN
    public function logout(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda berhasil keluar dari akun Admin.');
    }
}
