<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function dashboard()
    {
        // Stats calculate karna taake dashboard khali na lage
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'education' => Education::count(),
            'experience' => Experience::count(),
            'messages' => Message::where('is_read', false)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function login(Request $request)
    {
        $username = env('ADMIN_USERNAME');
        $password = env('ADMIN_PASSWORD');

        if ($request->username === $username && $request->password === $password) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Ghalat credentials hain bhai!');
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('login');
    }
}