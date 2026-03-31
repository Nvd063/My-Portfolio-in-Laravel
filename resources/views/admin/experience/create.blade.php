@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-800 p-8 rounded-3xl border border-gray-700 shadow-2xl">
    <h2 class="text-3xl font-bold mb-8 text-indigo-400">Add Work Experience</h2>
    
    <form action="{{ route('admin.experience.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Job Role / Title</label>
                <input type="text" name="role" placeholder="e.g. Senior Laravel Developer" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Company Name</label>
                <input type="text" name="company" placeholder="e.g. Google / Freelance" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500">
            </div>
        </div>

        <div>
            <label class="block mb-2 text-gray-400 font-medium">Duration</label>
            <input type="text" name="duration" placeholder="e.g. Jan 2022 - Present" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500">
        </div>

        <div>
            <label class="block mb-2 text-gray-400 font-medium">Responsibilities / Description</label>
            <textarea name="description" rows="5" placeholder="What did you do there?" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500"></textarea>
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 py-4 rounded-2xl font-bold text-white shadow-xl shadow-indigo-900/30 transition-all transform hover:-translate-y-1">
            Save Experience 💼
        </button>
    </form>
</div>
@endsection