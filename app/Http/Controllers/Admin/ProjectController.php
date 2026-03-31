<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'tech_stack' => 'required', // comma separated strings
        ]);

        // Logic for image upload
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('projects', 'public') : null;

        Project::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'tech_stack' => explode(',', $request->tech_stack), // string to array
            'image' => $imagePath,
            'github_link' => $request->github_link,
            'live_link' => $request->live_link,
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project added!');
    }
    // Edit Page dikhane ke liye
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    // Data update karne ke liye
    public function update(Request $request, Project $project)
    {
        $request->validate(['title' => 'required', 'description' => 'required']);

        if ($request->hasFile('image')) {
            // Purani image delete karna mat bhooliye ga (Storage use karke)
            $imagePath = $request->file('image')->store('projects', 'public');
            $project->image = $imagePath;
        }

        $project->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'tech_stack' => explode(',', $request->tech_stack),
            'github_link' => $request->github_link,
            'live_link' => $request->live_link,
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    // Delete karne ke liye
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted!');
    }
}