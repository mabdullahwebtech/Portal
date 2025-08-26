<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Get manager chat messages (API)
     */
    public function getManagerChat()
    {
        $user = auth()->user();
        
        if (!$user->manager_id) {
            return response()->json([
                'success' => false,
                'message' => 'No manager assigned'
            ], 400);
        }

        $manager = User::find($user->manager_id);
        
        $messages = Message::where(function ($query) use ($user, $manager) {
                $query->where('sender_id', $user->id)
                      ->where('receiver_id', $manager->id);
            })
            ->orWhere(function ($query) use ($user, $manager) {
                $query->where('sender_id', $manager->id)
                      ->where('receiver_id', $user->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'manager' => $manager,
            'messages' => $messages
        ]);
    }

    /**
     * Send message to manager (API)
     */
    public function sendManagerMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $user = auth()->user();

        if (!$user->manager_id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have a manager assigned.'
            ], 400);
        }

        $message = new Message();
        $message->sender_id = $user->id;
        $message->receiver_id = $user->manager_id;
        $message->message = $request->message;
        $message->save();

        DB::table('notifications')->insert([
            'user_id' => $user->manager_id,
            'order_id' => $message->id,
            'message' => "{$user->name}: {$message->message}",
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'sent_message' => $message
        ]);
    }
}