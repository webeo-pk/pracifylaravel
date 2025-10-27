<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function index()
{
    $teacherId = auth()->id();

    // Get all unique users who have chatted with the teacher
    $chats = User::whereHas('sentMessages', function($query) use ($teacherId) {
        $query->where('to_id', $teacherId);
    })->orWhereHas('receivedMessages', function($query) use ($teacherId) {
        $query->where('from_id', $teacherId);
    })->distinct()->get();

    return view('teacher.chat', compact('chats'));
}

public function show($userId)
{
    $teacherId = auth()->id();

    // Get messages between teacher and selected user
    $messages = Message::where(function($query) use ($teacherId, $userId) {
        $query->where('from_id', $teacherId)
              ->where('to_id', $userId);
    })->orWhere(function($query) use ($teacherId, $userId) {
        $query->where('from_id', $userId)
              ->where('to_id', $teacherId);
    })->get();

    // Get chat list
    $chats = User::whereHas('sentMessages', function($query) use ($teacherId) {
        $query->where('to_id', $teacherId);
    })->orWhereHas('receivedMessages', function($query) use ($teacherId) {
        $query->where('from_id', $teacherId);
    })->distinct()->get();

    return view('teacher.chat', compact('chats', 'messages', 'userId'));
}
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:255',
            'to_id' => 'required|exists:users,id'
        ]);

        $message = Message::create([
            'from_id' => auth()->id(),
            'to_id' => $request->to_id,
            'message' => $request->message
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['status' => 'Message sent']);
    }
}
