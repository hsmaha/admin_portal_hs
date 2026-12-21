<?php

namespace App\Http\Controllers\Admin;

use App\Events\OpenMessageSent;
use App\Http\Controllers\Controller;
use App\Notifications\OpenNewMessage;
use App\OpenChat;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Pusher\Pusher;

class OpenChatsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        return $messages = OpenChat::query()
            ->with('sender:id,name,avatar')
            ->whereType($request->type)
            ->latest()
            ->paginate(8);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if (str_contains($request->message, '@')) {
            $messageExplode = explode('@', $request->message);
            $name = $messageExplode[1];

            $subject = $request->message;
            // $pattern = "/^@([^ ]+)/";
            // preg_match($pattern, $subject, $matches);
            $name = $subject[1];
            $user = User::select('id', 'name','email')->where('name', $name)->first();
            if ($user) {
                $user->notify(new OpenNewMessage($request->message,$request->type));
                // Notification::send($user, new OpenNewMessage($request->message));
            }

        }
        OpenChat::create([
            'message' => $request->message,
            'type' => $request->type,
            'sender_id' => auth()->id(),
        ]);

        broadcast(new OpenMessageSent(auth()->user(), $request->message))->toOthers();

        return response()->json(['status' => true, 'message' => 'Message Sent.', 'test'=> $name]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        OpenChat::findOrFail($id)->delete();
        return response()->json(['status' => true, 'message' => 'Message successfully removed.']);
    }
}
