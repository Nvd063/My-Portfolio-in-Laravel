<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('category')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required',
            'icon' => 'nullable'
        ]);

        // Sirf name, category aur icon save hoga
        Skill::create($request->only(['name', 'category', 'icon']));
        return redirect()->route('admin.skills.index')->with('success', 'Skill added!');
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
        ]);

        $skill->update($request->only(['name', 'category', 'icon']));
        return redirect()->route('admin.skills.index')->with('success', 'Skill updated!');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }



    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skills.index')->with('success', 'Skill deleted!');
    }
}