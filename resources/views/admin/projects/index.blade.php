@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-white">All Projects</h2>
    <a href="{{ route('admin.projects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold transition-all">
        + Add New Project
    </a>
</div>

@if(session('success'))
    <div class="bg-green-500/20 border border-green-500 text-green-400 p-4 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-700/50">
            <tr>
                <th class="p-4 font-semibold text-gray-300">Image</th>
                <th class="p-4 font-semibold text-gray-300">Title</th>
                <th class="p-4 font-semibold text-gray-300">Tech Stack</th>
                <th class="p-4 font-semibold text-gray-300 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @foreach($projects as $project)
            <tr class="hover:bg-gray-700/30 transition-colors">
                <td class="p-4">
                    <img src="{{ asset('storage/' . $project->image) }}" class="w-16 h-10 object-cover rounded border border-gray-600">
                </td>
                <td class="p-4 font-medium text-white">{{ $project->title }}</td>
                <td class="p-4 text-sm text-gray-400">
                    @foreach($project->tech_stack as $tech)
                        <span class="bg-blue-900/30 text-blue-400 px-2 py-0.5 rounded text-xs border border-blue-500/20">{{ $tech }}</span>
                    @endforeach
                </td>
                <td class="p-4">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="text-yellow-500 hover:text-yellow-400 transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Pakka delete karna hai?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-400 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection