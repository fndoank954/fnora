<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeightClass;
use Illuminate\Http\Request;

class WeightClassController extends Controller
{
    public function index(Request $request)
    {
        $query = WeightClass::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('gender', 'like', "%{$search}%");
            });
        }

        $weightClasses = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.weight-classes.index', compact('weightClasses'));
    }

    public function create()
    {
        return view('admin.weight-classes.form', ['weightClass' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Putra,Putri,Campuran'],
            'min_weight' => ['required', 'numeric', 'min:0'],
            'max_weight' => ['required', 'numeric', 'gte:min_weight'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'max_weight.gte' => 'Berat badan maksimal harus lebih besar atau sama dengan minimal.',
        ]);

        WeightClass::create([
            'name' => trim($validated['name']),
            'category' => $validated['category'] ? trim($validated['category']) : null,
            'gender' => $validated['gender'],
            'min_weight' => $validated['min_weight'],
            'max_weight' => $validated['max_weight'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('master.weight-classes.index')
            ->with('success', 'Kelas tanding berhasil ditambahkan.');
    }

    public function edit(WeightClass $weightClass)
    {
        return view('admin.weight-classes.form', compact('weightClass'));
    }

    public function update(Request $request, WeightClass $weightClass)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Putra,Putri,Campuran'],
            'min_weight' => ['required', 'numeric', 'min:0'],
            'max_weight' => ['required', 'numeric', 'gte:min_weight'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $weightClass->update([
            'name' => trim($validated['name']),
            'category' => $validated['category'] ? trim($validated['category']) : null,
            'gender' => $validated['gender'],
            'min_weight' => $validated['min_weight'],
            'max_weight' => $validated['max_weight'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('master.weight-classes.index')
            ->with('success', 'Kelas tanding berhasil diperbarui.');
    }

    public function toggle(WeightClass $weightClass)
    {
        $weightClass->update(['is_active' => !$weightClass->is_active]);

        return back()->with('success', 'Status kelas tanding berhasil diperbarui.');
    }

    public function destroy(WeightClass $weightClass)
    {
        $weightClass->delete();

        return back()->with('success', 'Kelas tanding berhasil dihapus.');
    }
}
