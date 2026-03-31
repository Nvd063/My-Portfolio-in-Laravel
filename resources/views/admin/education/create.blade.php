@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto bg-gray-800 p-8 rounded-3xl shadow-2xl border border-gray-700">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.education.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white p-3 rounded-xl transition-all">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-3xl font-bold text-emerald-400 font-sans tracking-tight">Add New Qualification</h2>
    </div>

    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-500 text-red-500 p-4 rounded-xl mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('admin.education.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Degree / Qualification</label>
                <input type="text" name="degree" value="{{ old('degree') }}" placeholder="e.g. BS Computer Science" 
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all shadow-inner">
            </div>
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Institution</label>
                <input type="text" name="institution" value="{{ old('institution') }}" placeholder="e.g. University of Lahore" 
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all shadow-inner">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Duration</label>
                <input type="text" name="duration" value="{{ old('duration') }}" placeholder="e.g. 2020 - 2024" 
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
            </div>
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Grade / CGPA</label>
                <input type="text" name="grade" value="{{ old('grade') }}" placeholder="e.g. 3.8 CGPA" 
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
            </div>
            <div>
                <label class="block mb-2 text-gray-400 font-medium">Display Order</label>
                <input type="number" name="order" value="{{ old('order', 0) }}" 
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all">
            </div>
        </div>

        <div>
            <label class="block mb-2 text-gray-400 font-medium">Brief Description (Optional)</label>
            <textarea name="description" rows="4" placeholder="Mention your majors or key projects..."
                class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white focus:border-emerald-500 outline-none transition-all shadow-inner">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 py-4 rounded-2xl font-bold text-white shadow-xl shadow-emerald-900/30 transition-all transform hover:-translate-y-1">
            Save Qualification 🎓
        </button>
    </form>
</div>
@endsection