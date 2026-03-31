<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        $skills = Skill::all()->groupBy('category'); // Categories wise group kar diya
        $education = Education::orderBy('order', 'asc')->get();
        $experience = Experience::latest()->get();

        return view('welcome', compact('projects', 'skills', 'education', 'experience'));
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        Message::create($validated);
        return back()->with('success', 'Your message has been sent successfully!');
    }
}