@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-800 p-8 rounded-3xl border border-gray-700 shadow-2xl">
    <h2 class="text-3xl font-bold mb-8 text-indigo-400">Edit Experience</h2>
    
    <form action="{{ route('admin.experience.update', $experience->id) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Job Role</label>
                <input type="text" name="role" value="{{ old('role', $experience->role) }}" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Company</label>
                <input type="text" name="company" value="{{ old('company', $experience->company) }}" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500">
            </div>
        </div>

        <div>
            <label class="block mb-2 text-gray-400 font-medium">Duration</label>
            <input type="text" name="duration" value="{{ old('duration', $experience->duration) }}" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white">
        </div>

        <div>
            <label class="block mb-2 text-gray-400 font-medium">Description</label>
            <textarea name="description" rows="5" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-indigo-500">{{ old('description', $experience->description) }}</textarea>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 py-4 rounded-2xl font-bold text-white shadow-lg transition-all">
                Update 🔄
            </button>
            <a href="{{ route('admin.experience.index') }}" class="px-8 py-4 bg-gray-700 hover:bg-gray-600 rounded-2xl font-bold text-white text-center">Cancel</a>
        </div>
    </form>
</div>
@endsection