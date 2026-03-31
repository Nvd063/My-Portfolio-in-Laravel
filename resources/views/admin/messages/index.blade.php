@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-white">Inquiries & Messages</h2>
    <p class="text-gray-400">Potential clients who contacted you via portfolio.</p>
</div>

<div class="bg-gray-800 rounded-3xl border border-gray-700 overflow-hidden shadow-2xl">
    <table class="w-full text-left">
        <thead class="bg-gray-700/50">
            <tr>
                <th class="p-5 text-gray-300 font-semibold">Status</th>
                <th class="p-5 text-gray-300 font-semibold">Sender</th>
                <th class="p-5 text-gray-300 font-semibold">Subject</th>
                <th class="p-5 text-gray-300 font-semibold">Date</th>
                <th class="p-5 text-gray-300 font-semibold text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @foreach($messages as $msg)
            <tr class="hover:bg-gray-700/30 transition-all {{ !$msg->is_read ? 'bg-blue-500/5 border-l-4 border-l-blue-500' : '' }}">
                <td class="p-5">
                    @if(!$msg->is_read)
                        <span class="px-2 py-1 bg-blue-600 text-[10px] uppercase font-bold rounded-full">New</span>
                    @else
                        <span class="text-gray-500 text-xs italic">Read</span>
                    @endif
                </td>
                <td class="p-5">
                    <div class="text-white font-bold">{{ $msg->name }}</div>
                    <div class="text-gray-500 text-sm">{{ $msg->email }}</div>
                </td>
                <td class="p-5 text-gray-300">{{ Str::limit($msg->subject, 40) }}</td>
                <td class="p-5 text-gray-500 text-sm">{{ $msg->created_at->diffForHumans() }}</td>
                <td class="p-5">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.messages.show', $msg->id) }}" class="p-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white transition-all">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 bg-gray-700 hover:bg-red-600 rounded-lg text-red-500 hover:text-white transition-all">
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