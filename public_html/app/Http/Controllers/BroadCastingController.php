<?php

namespace App\Http\Controllers;

use App\User;
use Pusher\Pusher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class BroadCastingController extends Controller
{
    public function __invoke(Request $request)
    {
        $pusher = new Pusher(config('broadcasting.connections.pusher.key'), config('broadcasting.connections.pusher.secret'), config('broadcasting.connections.pusher.app_id'));

        return $pusher->socket_auth($request->request->get('channel_name'), $request->request->get('socket_id'));
    }

    
    /**
     * Authenticate the request for channel access.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function authenticate(Request $request)
    {
        return Broadcast::auth($request);
    }

    public function pusherPresence(Request $request){

        \Log::info($request->all());
    }
}
