@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-white tracking-tight">Academic Background</h2>
    <a href="{{ route('admin.education.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-xl font-bold transition-all shadow-lg shadow-emerald-900/20">
        + Add Education
    </a>
</div>

<div class="grid gap-4">
    @foreach($education as $edu)
    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 flex justify-between items-center hover:border-emerald-500/50 transition-all">
        <div>
            <h3 class="text-xl font-bold text-emerald-400">{{ $edu->degree }}</h3>
            <p class="text-gray-300">{{ $edu->institution }}</p>
            <span class="text-sm text-gray-500 font-mono">{{ $edu->duration }}</span>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.education.edit', $edu->id) }}" class="p-2 bg-gray-700 rounded-lg text-yellow-500 hover:bg-yellow-500 hover:text-white transition-all">
                <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.education.destroy', $edu->id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="p-2 bg-gray-700 rounded-lg text-red-500 hover:bg-red-500 hover:text-white transition-all">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection