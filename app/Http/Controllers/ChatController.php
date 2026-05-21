<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ChatController extends Controller
{
    public function index()
    {
        if (!session('user')) {
            return redirect('/');
        }

        return view('chat');
    }

    public function send(Request $request)
    {
        $user = session('user');
        $filePath = null;

        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('uploads', 'public');
        }

        Message::create([
            'user_id' => $user->id,
            'message' => $request->message ?? '',
            'file_path' => $filePath,
            'reactions' => json_encode([])
        ]);

        return redirect('/chat');
    }

    public function update(Request $request, $id)
    {
        $message = Message::findOrFail($id);
        if (session('user')->id !== $message->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $message->update([
            'message' => $request->message,
            'is_edited' => true
        ]);

        return response()->json(['success' => true]);
    }

    public function react(Request $request, $id)
    {
        $message = Message::findOrFail($id);
        $userId = session('user')->id;
        $emoji = $request->emoji;

        $reactions = json_decode($message->reactions, true) ?: [];
        
        // Toggle reaction logic
        $found = false;
        foreach ($reactions as $key => $reaction) {
            if ($reaction['user_id'] == $userId && $reaction['emoji'] == $emoji) {
                unset($reactions[$key]);
                $found = true;
                break;
            }
        }

        if (!$found) {
            $reactions[] = [
                'user_id' => $userId,
                'username' => session('user')->username,
                'emoji' => $emoji
            ];
        }

        $message->update(['reactions' => json_encode(array_values($reactions))]);

        return response()->json(['success' => true]);
    }

    public function fetch()
    {
        $messages = Message::with('user')
                    ->orderBy('id', 'asc')
                    ->get();

        return response()->json($messages);
    }

        public function deleteAll()
    {
        // Double-check authorization on the backend
        if (!session()->has('user') || session('user')->role !== 'admin') {
            return redirect('/chat')->with('error', 'Unauthorized action.');
        }

        // Assuming your model is named Message, this will empty the table.
        // Make sure to import the Model at the top of your controller (e.g., use App\Models\Message;)
        Message::truncate();
        
        // Alternatively, if truncate() causes issues with foreign keys, use:
        // \App\Models\Message::query()->delete();

        return redirect('/chat');
    }


}