@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-white">Work Experience</h2>
    <a href="{{ route('admin.experience.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20">
        + Add Experience
    </a>
</div>

<div class="space-y-4">
    @foreach($experiences as $exp)
    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 flex justify-between items-center group hover:border-indigo-500 transition-all">
        <div class="flex items-start gap-4">
            <div class="bg-indigo-500/10 p-3 rounded-lg text-indigo-400">
                <i class="fas fa-briefcase text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold text-white">{{ $exp->role }}</h3>
                <p class="text-indigo-400 font-medium">{{ $exp->company }}</p>
                <span class="text-sm text-gray-500 font-mono">{{ $exp->duration }}</span>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.experience.edit', $exp->id) }}" class="p-2 bg-gray-700 rounded-lg text-yellow-500 hover:bg-yellow-500 hover:text-white transition-all">
                <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.experience.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Pakka delete?')">
                @csrf @method('DELETE')
                <button type="submit" class="p-2 bg-gray-700 rounded-lg text-red-500 hover:bg-red-500 hover:text-white transition-all">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection