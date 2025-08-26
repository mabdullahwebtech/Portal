<?php




namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->where('manager_id' , '=' , auth()->id())->get(); // Exclude the logged-in user
        return view('chat.index', compact('users'));

        // return view('chat.index', compact('messages', 'managers'));
    }



    public function showChat($receiver_id)
    {
        $user = auth()->user();
        $receiver = User::findOrFail($receiver_id);

        // Fetch messages between logged-in user and selected receiver
        $messages = Message::where(function ($query) use ($user, $receiver) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $receiver->id);
        })->orWhere(function ($query) use ($user, $receiver) {
            $query->where('sender_id', $receiver->id)
                  ->where('receiver_id', $user->id);
        })->orderBy('created_at', 'asc')->get();

        return view('chat.show', compact('receiver', 'messages'));
    }
    public function UsersendMessage(Request $request, $receiver_id)
    {
        // Validate the request
        $request->validate([
            'message' => 'required|string|max:255',
        ]);

        // Save the message
        $message = new Message();
        $message->sender_id = auth()->user()->id;
        $message->receiver_id = $receiver_id; // Use parameter instead of $request->receiver_id
        $message->message = $request->message;
        $message->save();

        DB::table('notifications')->insert([
            'user_id' => $receiver_id,
            'order_id' => $message->id, // PM who added the product
             // PM who added the product
            'message' => " {$message->message}  .",
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);





        // Redirect to chat page
        return redirect()->route('chat.show', $receiver_id);
    }




    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:500',
        ]);

        $message = new Message();
        $message->sender_id = auth()->user()->id;
        $message->receiver_id = $request->receiver_id;
        $message->message = $request->message;
        $message->save();
        die;

        return redirect()->route('chat')->with('success', 'Message sent!');
    }


    public function getMessages()
    {
        $user = auth()->user();

        if ($user->manager_id) {
            // Manager: Get messages from users whose manager is the logged-in user
            $messages = Message::where('receiver_id', $user->id)->get();
        } else {
            // Regular user: Get messages sent to the user's manager
            $messages = Message::where('sender_id', $user->id)->get();
        }

        return response()->json($messages);
    }


//To send Manager


    public function sendToManagerForm()
    {
        $user = auth()->user();




        $manager = User::find($user->manager_id);


        $user = auth()->user();

        // Get the user's manager
        $manager = User::find($user->manager_id); // Assuming 'manager_id' is the column for the user's manager

        // Get all messages where either the sender_id or receiver_id is the user or the manager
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
// print_r($messages);
// die;


        return view('chat.send_to_manager', compact('manager', 'messages'));
    }

    // Function to send a message to the manager
    public function sendToManager(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $user = auth()->user();

        // Ensure the user is trying to send the message to their actual manager
        if (!$user->manager_id) {
            return response()->json(['error' => 'You do not have a manager assigned.'], 400);
        }

        // Send message to manager
        $message = new Message();
        $message->sender_id = $user->id;
        $message->receiver_id = $user->manager_id;
        $message->message = $request->message;
        $message->save();




        DB::table('notifications')->insert([
            'user_id' => $user->manager_id,
            'order_id' => $message->id, // PM who added the product
             // PM who added the product
            'message' => "{$user->name} :      {$message->message}   .",
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Return success message to AJAX
        return redirect()->route('send-to-manager')->with('success', 'Message sent successfully.');
    }







    // public function showMessagesToManager()
    // {
    //     // Get the authenticated user
    //     $user = auth()->user();

    //     // Get the user's manager
    //     $manager = User::find($user->manager_id);

    //     // Get all messages where either the sender_id or receiver_id is the user or the manager
    //     $messages = Message::where(function ($query) use ($user, $manager) {
    //         $query->where('sender_id', $user->id)
    //               ->where('receiver_id', $manager->id);
    //     })
    //     ->orWhere(function ($query) use ($user, $manager) {
    //         $query->where('sender_id', $manager->id)
    //               ->where('receiver_id', $user->id);
    //     })

    //     ->get();

    //     return view('chat.send_to_manager', compact('manager', 'messages'));
    // }
}
