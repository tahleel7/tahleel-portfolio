<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('category')->orderBy('sort_order')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:languages,frontend,backend,databases,datascience,delivery,tools',
            'sort_order' => 'nullable|integer',
        ]);

        Skill::create([
            'name' => $request->name,
            'category' => $request->category,
            'sort_order' => $request->sort_order ?? (Skill::where('category', $request->category)->max('sort_order') + 1),
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill added successfully!');
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:languages,frontend,backend,databases,datascience,delivery,tools',
            'sort_order' => 'nullable|integer',
        ]);

        $skill->update([
            'name' => $request->name,
            'category' => $request->category,
            'sort_order' => $request->sort_order ?? $skill->sort_order,
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill updated successfully!');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skills.index')->with('success', 'Skill deleted successfully!');
    }
}
