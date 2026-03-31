@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center text-gray-400 hover:text-white mb-6 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Back to Inbox
    </a>

    <div class="bg-gray-800 rounded-3xl border border-gray-700 shadow-2xl overflow-hidden">
        <div class="p-8 border-b border-gray-700 bg-gray-700/20">
            <h2 class="text-2xl font-bold text-white mb-2">{{ $message->subject ?? 'No Subject' }}</h2>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-xl font-bold text-white">
                    {{ substr($message->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-lg font-semibold text-white">{{ $message->name }}</div>
                    <div class="text-blue-400 text-sm">{{ $message->email }}</div>
                </div>
                <div class="ml-auto text-gray-500 text-sm italic">
                    {{ $message->created_at->format('M d, Y - h:i A') }}
                </div>
            </div>
        </div>
        
        <div class="p-8 text-gray-300 leading-relaxed text-lg italic bg-gray-900/50">
            "{{ $message->message }}"
        </div>

        <div class="p-6 bg-gray-800 border-t border-gray-700 flex justify-end">
            <a href="mailto:{{ $message->email }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                Reply via Email <i class="fas fa-paper-plane ml-2"></i>
            </a>
        </div>
    </div>
</div>
@endsection