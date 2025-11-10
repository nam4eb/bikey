<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Start or get existing open conversation for current user/guest
    public function start(Request $request)
    {
        $user = Auth::user();
        $guestToken = $request->input('guest_token') ?: $request->header('X-Guest-Token');
        if (!$user && !$guestToken) {
            $guestToken = Str::uuid()->toString();
        }

        $conversation = Conversation::query()
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(!$user, fn ($q) => $q->where('guest_token', $guestToken))
            ->where('status', 'open')
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id' => $user?->id,
                'guest_token' => $user ? null : $guestToken,
                'status' => 'open',
                'last_message_at' => now(),
            ]);
            // Seed a welcome message from admin/bot
            Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => 'admin',
                'content' => 'Xin chào! Chúng tôi có thể hỗ trợ gì cho bạn?',
            ]);
        }

        $messages = Message::where('conversation_id', $conversation->id)
            ->orderBy('id', 'asc')
            ->take(50)
            ->get();

        return response()->json([
            'guest_token' => $guestToken,
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    // List messages, optionally only those after a given id
    public function messages(Request $request, Conversation $conversation)
    {
        if (!$this->authorized($request, $conversation)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $afterId = (int) $request->query('after_id', 0);

        $query = Message::where('conversation_id', $conversation->id)
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->orderBy('id', 'asc');

        return $query->take(100)->get();
    }

    // Send a message from the current user/guest
    public function send(Request $request, Conversation $conversation)
    {
        if (!$this->authorized($request, $conversation)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $user = Auth::user();
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user?->id,
            'sender_type' => $user ? 'user' : 'guest',
            'content' => $data['content'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        return $message->fresh();
    }

    private function authorized(Request $request, Conversation $conversation): bool
    {
        $user = Auth::user();
        if ($user && $conversation->user_id === $user->id) {
            return true;
        }
        $guestToken = $request->header('X-Guest-Token') ?: $request->query('guest_token');
        if ($guestToken && $conversation->guest_token === $guestToken) {
            return true;
        }
        return false;
    }
}

