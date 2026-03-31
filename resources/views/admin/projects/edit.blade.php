@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-800 p-8 rounded-2xl shadow-2xl border border-gray-700">
    <h2 class="text-3xl font-bold mb-6 text-yellow-400">Edit Project: {{ $project->title }}</h2>
    
    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block mb-2 font-semibold">Project Title</label>
            <input type="text" name="title" value="{{ $project->title }}" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block mb-2 font-semibold text-gray-300">Tech Stack (Comma Separated)</label>
            <input type="text" name="tech_stack" value="{{ implode(',', $project->tech_stack) }}" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">
        </div>

        <div>
            <label class="block mb-2 font-semibold">Description</label>
            <textarea name="description" rows="4" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">{{ $project->description }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 font-semibold">GitHub Link</label>
                <input type="url" name="github_link" value="{{ $project->github_link }}" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">
            </div>
            <div>
                <label class="block mb-2 font-semibold">Live Demo Link</label>
                <input type="url" name="live_link" value="{{ $project->live_link }}" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">
            </div>
        </div>

        <div>
            <label class="block mb-2 font-semibold text-gray-300">Current Image</label>
            <img src="{{ asset('storage/' . $project->image) }}" class="w-32 h-20 object-cover rounded-lg mb-2 border border-gray-600">
            <input type="file" name="image" class="w-full text-gray-400">
        </div>

        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 py-3 rounded-xl font-bold text-lg shadow-lg transition-all">
            Update Project 🔄
        </button>
    </form>
</div>
@endsection