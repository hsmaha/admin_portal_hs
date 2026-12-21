<?php

namespace App\Http\Controllers\Admin;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Message;
use App\Notifications\ChatNewMessage;
use App\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function chatUsers(Request $request)
    {
        $users =  User::query()
       ->with(['latestMessage' => function($query){
            $query->where('receiver_id', auth()->id());
        }])
        ->select(['id', 'name', 'about', 'avatar'])
        ->withCount(['unseenMssages as unseen_messages' => function ($query) use ($request) {
            $query->where('sender_id', $request->id)
                    ->where('is_seen', 0);
          
        }])
        ->withCount(['messages as latest_message_date' => function($query) {
            $query->select(\DB::raw('max(messages.created_at)'));
        }])
        ->orderByDesc('latest_message_date')
        ->activeUsers()
        ->where('id', '!=', auth()->id())
        ->get();
        
        return $users;
    }

    public function fetchMessages(Request $request)
    {

        $receiverId = $request->id;
        $senderId = auth()->user()->id;

        $messages = Message::query()
        ->with(['sender:id,name,avatar','receiver:id,name,avatar'])
        ->fetchMessages($senderId, $receiverId)
        ->latest()
        ->paginate(12);

        // Message::query()->updateUnseenMessages($senderId);

        return $messages;
    }

    public function sendMessage(Request $request)
    {
        $messagePayload = json_decode($request->data,true);
        $receiver_user = User::query()
        ->select('id', 'name')
        ->where('id', $messagePayload['receiver_id'])
        ->first();
        
        $sender_user = User::query()
        ->select('id', 'name')
        ->where('id', $messagePayload['sender_id'])
        ->first();

        $newMessage = (new Message())
        ->sendMessage($request, $messagePayload);
        broadcast(
            new MessageSent($receiver_user, $newMessage)
        )->toOthers();

        $receiver_user->notify(new ChatNewMessage($messagePayload, $sender_user));

        return response()->json(['status' => true, 'message' => 'Message Sent.']);
    }

    public function deleteMessage(Request $request){

        Message::where([
            'id' => $request->id,
            'sender_id' => auth()->id()
        ])
        ->delete();
        return response()->json(['status' => true, 'message' => 'Message Deleted.']);
    }
}
