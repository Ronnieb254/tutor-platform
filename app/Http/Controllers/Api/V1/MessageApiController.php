<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageApiController extends Controller
{
    public function inbox(Request $request)
    {
        $user = $request->user();
        
        // Get list of conversations with last message
        $conversations = Message::select('messages.*')
            ->where(function ($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id 
                    ? $message->receiver_id 
                    : $message->sender_id;
            })
            ->map(function ($messages) {
                return $messages->first();
            })
            ->values();

        return MessageResource::collection($conversations);
    }

    public function getThread(Request $request, $userId)
    {
        $user = $request->user();
        
        $messages = Message::where(function ($query) use ($user, $userId) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($user, $userId) {
            $query->where('sender_id', $userId)
                  ->where('receiver_id', $user->id);
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at', 'asc')
        ->get();

        // Mark messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return MessageResource::collection($messages);
    }

    public function sendMessage(Request $request, $userId)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:1000',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        $receiver = User::findOrFail($userId);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $userId,
            'booking_id' => $validated['booking_id'] ?? null,
            'body' => $validated['body'],
        ]);

        return new MessageResource($message->load(['sender', 'receiver']));
    }
}
