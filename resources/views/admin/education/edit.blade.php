@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto bg-gray-800 p-8 rounded-3xl shadow-2xl border border-gray-700">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.education.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white p-3 rounded-xl transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="text-3xl font-bold text-emerald-400 font-sans tracking-tight">Edit Qualification</h2>
        </div>
        <span class="text-gray-500 text-sm font-mono">ID: #{{ $education->id }}</span>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.education.update', $education->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Degree -->
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Degree / Qualification</label>
                <input type="text" name="degree" value="{{ old('degree', $education->degree) }}" 
                    class="w-full bg-gray-900 border @error('degree') border-red-500 @else border-gray-700 @enderror p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
                @error('degree') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Institution -->
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Institution</label>
                <input type="text" name="institution" value="{{ old('institution', $education->institution) }}" 
                    class="w-full bg-gray-900 border @error('institution') border-red-500 @else border-gray-700 @enderror p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
                @error('institution') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Duration -->
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Duration (Years)</label>
                <input type="text" name="duration" value="{{ old('duration', $education->duration) }}" placeholder="e.g. 2020 - 2024"
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
            </div>

            <!-- Grade -->
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Grade / CGPA</label>
                <input type="text" name="grade" value="{{ old('grade', $education->grade) }}" placeholder="3.8 CGPA"
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
            </div>

            <!-- Order -->
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Display Order</label>
                <input type="number" name="order" value="{{ old('order', $education->order) }}"
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block mb-2 text-gray-400 font-medium">Brief Description (Optional)</label>
            <textarea name="description" rows="4" 
                class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">{{ old('description', $education->description) }}</textarea>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col md:flex-row gap-4 pt-4">
            <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-700 py-4 rounded-2xl font-bold text-white shadow-xl shadow-emerald-900/30 transition-all transform hover:-translate-y-1">
                Update Record 🔄
            </button>
            <a href="{{ route('admin.education.index') }}" class="px-10 py-4 bg-gray-700 hover:bg-gray-600 rounded-2xl font-bold text-white transition-all text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection