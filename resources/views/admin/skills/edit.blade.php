@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-3xl border border-gray-700 shadow-2xl">
        <h2 class="text-3xl font-bold mb-8 text-yellow-500">Edit Skill: {{ $skill->name }}</h2>

        <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2 text-gray-400 font-medium">Skill Name</label>
                <input type="text" name="name" value="{{ old('name', $skill->name) }}"
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-yellow-500">
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-gray-400 font-medium">Category</label>
                    <select name="category"
                        class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none">
                        <option value="Frontend" {{ $skill->category == 'Frontend' ? 'selected' : '' }}>Frontend</option>
                        <option value="Backend" {{ $skill->category == 'Backend' ? 'selected' : '' }}>Backend</option>
                        <option value="Database" {{ $skill->category == 'Database' ? 'selected' : '' }}>Database</option>
                        <option value="Tools" {{ $skill->category == 'Tools' ? 'selected' : '' }}>Tools/DevOps</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-gray-400 font-medium">Proficiency Level</label>
                    <select name="percent"
                        class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-yellow-500">
                        <option value="40" {{ (old('percent', $skill->percent ?? '') == '40') ? 'selected' : '' }}>Beginner
                        </option>
                        <option value="60" {{ (old('percent', $skill->percent ?? '') == '60') ? 'selected' : '' }}>
                            Intermediate</option>
                        <option value="80" {{ (old('percent', $skill->percent ?? '') == '80') ? 'selected' : '' }}>Expert
                        </option>
                        <option value="100" {{ (old('percent', $skill->percent ?? '') == '100') ? 'selected' : '' }}>Master /
                            Professional</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block mb-2 text-gray-400 font-medium">Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon', $skill->icon) }}"
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white font-mono">
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit"
                    class="flex-1 bg-yellow-500 hover:bg-yellow-600 py-4 rounded-2xl font-bold text-black transition-all shadow-lg">
                    Update Skill 🔄
                </button>
                <a href="{{ route('admin.skills.index') }}"
                    class="px-8 py-4 bg-gray-700 hover:bg-gray-600 rounded-2xl text-white font-bold transition-all text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection