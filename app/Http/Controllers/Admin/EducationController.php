<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $education = Education::orderBy('order', 'asc')->get();
        return view('admin.education.index', compact('education'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'degree' => 'required',
            'institution' => 'required',
            'duration' => 'required',
        ]);

        Education::create($request->all());
        return redirect()->route('admin.education.index')->with('success', 'Education added!');
    }

    // Edit Page dikhane ke liye
    public function edit(Education $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    // Data update karne ke liye
    public function update(Request $request, Education $education)
    {
        // 1. Data Validate karein
        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'grade' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        // 2. Data Update karein
        $education->update($validated);

        // 3. Wapis Index page par bhej dein aik message ke saath
        return redirect()
            ->route('admin.education.index')
            ->with('success', 'Education record updated successfully! ✅');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('admin.education.index')->with('success', 'Deleted!');
    }
}