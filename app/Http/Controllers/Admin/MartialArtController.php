<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MartialArt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MartialArtController extends Controller
{
    public function index(Request $request)
    {
        $query = MartialArt::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $martialArts = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.martial-arts.index', compact('martialArts'));
    }

    public function create()
    {
        return view('admin.martial-arts.form', ['martialArt' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('martial_arts', 'code')],
            'name' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode cabang wajib diisi.',
            'code.unique' => 'Kode cabang sudah digunakan.',
            'name.required' => 'Nama cabang wajib diisi.',
        ]);

        MartialArt::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('master.martial-arts.index')
            ->with('success', 'Cabang bela diri berhasil ditambahkan.');
    }

    public function edit(MartialArt $martialArt)
    {
        return view('admin.martial-arts.form', compact('martialArt'));
    }

    public function update(Request $request, MartialArt $martialArt)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('martial_arts', 'code')->ignore($martialArt->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode cabang wajib diisi.',
            'code.unique' => 'Kode cabang sudah digunakan.',
            'name.required' => 'Nama cabang wajib diisi.',
        ]);

        $martialArt->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('master.martial-arts.index')
            ->with('success', 'Cabang bela diri berhasil diperbarui.');
    }

    public function toggle(MartialArt $martialArt)
    {
        $martialArt->update(['is_active' => !$martialArt->is_active]);

        return back()->with('success', 'Status cabang bela diri berhasil diperbarui.');
    }

    public function destroy(MartialArt $martialArt)
    {
        $martialArt->delete();

        return back()->with('success', 'Cabang bela diri berhasil dihapus.');
    }
}
