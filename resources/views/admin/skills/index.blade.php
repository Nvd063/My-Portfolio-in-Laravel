@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-white">My Skills</h2>
    <a href="{{ route('admin.skills.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-2 rounded-xl font-bold transition-all">
        + Add New Skill
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($skills as $skill)
    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-lg relative overflow-hidden group">
        <div class="flex justify-between items-start mb-4">
            <div class="bg-gray-700 p-3 rounded-lg text-yellow-500 text-2xl">
                <i class="{{ $skill->icon ?? 'fas fa-code' }}"></i>
            </div>
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.skills.edit', $skill->id) }}" class="text-yellow-500 hover:text-yellow-400"><i class="fas fa-edit"></i></a>
                <form action="{{ route('admin.skills.destroy', $skill->id) }}" method="POST" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-400"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
        <h3 class="text-xl font-bold text-white">{{ $skill->name }}</h3>
        <p class="text-gray-400 text-sm mb-4">{{ $skill->category }}</p>
        
        
    </div>
    @endforeach
</div>
@endsection