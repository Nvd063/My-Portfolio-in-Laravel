@extends('layouts.admin')

@section('content')
<div class="mb-10">
    <h2 class="text-4xl font-bold text-white tracking-tight">Admin Dashboard</h2>
    <p class="text-gray-400 mt-2">Manage your portfolio content from here.</p>
</div>

<!-- Main Options Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    
    <!-- Projects Management -->
    <a href="{{ route('admin.projects.index') }}" class="group bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-blue-500 transition-all shadow-xl">
        <div class="bg-blue-500/10 w-16 h-16 rounded-2xl flex items-center justify-center text-blue-500 text-3xl mb-6 group-hover:scale-110 transition-transform">
            <i class="fas fa-tasks"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Projects</h3>
        <p class="text-gray-400 text-sm">Add, Edit or Delete your works.</p>
        <div class="mt-4 text-blue-400 font-mono text-xs">{{ $stats['projects'] }} Items</div>
    </a>

    <!-- Skills Management -->
    <a href="{{ route('admin.skills.index') }}" class="group bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-yellow-500 transition-all shadow-xl">
        <div class="bg-yellow-500/10 w-16 h-16 rounded-2xl flex items-center justify-center text-yellow-500 text-3xl mb-6 group-hover:scale-110 transition-transform">
            <i class="fas fa-lightbulb"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Skills</h3>
        <p class="text-gray-400 text-sm">Manage your tech stack & icons.</p>
        <div class="mt-4 text-yellow-400 font-mono text-xs">{{ $stats['skills'] }} Items</div>
    </a>

    <!-- Education Management -->
    <a href="{{ route('admin.education.index') }}" class="group bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-emerald-500 transition-all shadow-xl">
        <div class="bg-emerald-500/10 w-16 h-16 rounded-2xl flex items-center justify-center text-emerald-500 text-3xl mb-6 group-hover:scale-110 transition-transform">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Education</h3>
        <p class="text-gray-400 text-sm">Update your academic history.</p>
        <div class="mt-4 text-emerald-400 font-mono text-xs">{{ $stats['education'] }} Items</div>
    </a>

    <!-- Experience Management -->
    <a href="{{ route('admin.experience.index') }}" class="group bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-indigo-500 transition-all shadow-xl">
        <div class="bg-indigo-500/10 w-16 h-16 rounded-2xl flex items-center justify-center text-indigo-500 text-3xl mb-6 group-hover:scale-110 transition-transform">
            <i class="fas fa-briefcase"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Experience</h3>
        <p class="text-gray-400 text-sm">Manage your work history.</p>
        <div class="mt-4 text-indigo-400 font-mono text-xs">{{ $stats['experience'] }} Items</div>
    </a>

</div>

<!-- Bottom Row: Messages & Live View -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between bg-gray-800 p-6 rounded-2xl border border-gray-700 hover:bg-gray-700/50 transition-all">
        <div class="flex items-center gap-4">
            <div class="text-red-400 text-xl"><i class="fas fa-envelope"></i></div>
            <span class="text-white font-bold text-lg">Inbox Messages</span>
        </div>
        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">{{ $stats['messages'] }} New</span>
    </a>

    <a href="{{ route('portfolio.home') }}" target="_blank" class="flex items-center justify-between bg-blue-600 p-6 rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-900/30">
        <div class="flex items-center gap-4 text-white">
            <div class="text-xl"><i class="fas fa-external-link-alt"></i></div>
            <span class="font-bold text-lg">View Live Portfolio</span>
        </div>
        <i class="fas fa-arrow-right text-white/50"></i>
    </a>
</div>
@endsection