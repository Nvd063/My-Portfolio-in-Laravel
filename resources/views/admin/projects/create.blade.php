@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-800 p-8 rounded-2xl shadow-2xl border border-gray-700">
    <h2 class="text-3xl font-bold mb-6 text-blue-400">Add New Project</h2>
    
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div>
            <label class="block mb-2 font-semibold">Project Title</label>
            <input type="text" name="title" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block mb-2 font-semibold">Tech Stack (Comma Separated)</label>
            <input type="text" name="tech_stack" placeholder="Laravel, MySQL, React" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">
        </div>

        <div>
            <label class="block mb-2 font-semibold">Description</label>
            <textarea name="description" rows="4" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 font-semibold">GitHub Link</label>
                <input type="url" name="github_link" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">
            </div>
            <div>
                <label class="block mb-2 font-semibold">Live Demo Link</label>
                <input type="url" name="live_link" class="w-full bg-gray-700 border border-gray-600 p-3 rounded-lg">
            </div>
        </div>

        <div>
            <label class="block mb-2 font-semibold">Project Thumbnail</label>
            <input type="file" name="image" class="w-full text-gray-400">
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold text-lg shadow-lg shadow-blue-500/20 transition-all">
            Save Project 🚀
        </button>
    </form>
</div>
@endsection