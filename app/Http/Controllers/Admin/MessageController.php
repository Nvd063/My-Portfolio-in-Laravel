<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;


class MessageController extends Controller
{
    // Saare messages dikhane ke liye
    public function index()
    {
        $messages = Message::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    // Message ko detail mein parhne ke liye
    public function show(Message $message)
    {
        // Jab message khul jaye toh 'is_read' true kar dein
        $message->update(['is_read' => true]);
        return view('admin.messages.show', compact('message'));
    }

    // Message delete karne ke liye
    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted!');
    }
}