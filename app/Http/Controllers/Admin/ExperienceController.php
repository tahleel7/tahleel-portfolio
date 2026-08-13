<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('sort_order')->latest()->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'period' => 'required|string|max:255',
            'responsibilities' => 'nullable|string',
            'is_current' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        Experience::create([
            'role' => $request->role,
            'organization' => $request->organization,
            'period' => $request->period,
            'responsibilities' => $request->responsibilities,
            'is_current' => $request->has('is_current'),
            'sort_order' => $request->sort_order ?? (Experience::max('sort_order') + 1),
        ]);

        return redirect()->route('admin.experiences.index')->with('success', 'Experience record created successfully!');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $request->validate([
            'role' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'period' => 'required|string|max:255',
            'responsibilities' => 'nullable|string',
            'is_current' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $experience->update([
            'role' => $request->role,
            'organization' => $request->organization,
            'period' => $request->period,
            'responsibilities' => $request->responsibilities,
            'is_current' => $request->has('is_current'),
            'sort_order' => $request->sort_order ?? $experience->sort_order,
        ]);

        return redirect()->route('admin.experiences.index')->with('success', 'Experience record updated successfully!');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        return redirect()->route('admin.experiences.index')->with('success', 'Experience record deleted successfully!');
    }
}
