@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-3xl border border-gray-700 shadow-2xl">
        <h2 class="text-3xl font-bold mb-8 text-yellow-500">Add New Tech Skill</h2>

        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-400 p-4 rounded-xl mb-6 text-sm">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.skills.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-gray-400">Skill Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Laravel"
                        class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-yellow-500">
                </div>

                <div>
                    <label class="block mb-2 text-gray-400 font-medium">Category</label>
                    <select name="category" required
                        class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white outline-none focus:border-yellow-500">
                        <option value="Frontend">Frontend</option>
                        <option value="Backend">Backend</option>
                        <option value="Database">Database</option>
                        <option value="Tools">Tools/DevOps</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block mb-2 text-gray-400 font-medium text-sm">FontAwesome Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon') }}" placeholder="fa-brands fa-laravel"
                    class="w-full bg-gray-900 border border-gray-700 p-4 rounded-xl text-white font-mono text-sm outline-none focus:border-yellow-500">
            </div>

            <button type="submit"
                class="w-full bg-yellow-500 hover:bg-yellow-600 py-4 rounded-2xl font-bold text-black shadow-xl shadow-yellow-500/20 transition-all transform hover:-translate-y-1">
                Add Skill to Portfolio 🚀
            </button>
        </form>
    </div>
@endsection