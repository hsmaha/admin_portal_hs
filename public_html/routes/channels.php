<?php

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('online', function ($user) {
    return ['id' => $user->id, 'name' => $user->name, 'avatar' => $user->avatar];
});

Broadcast::channel('message.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('typing.{id}', function ($user, $id) {
    // return $id;
    return true;
});
Broadcast::channel('App.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});


Broadcast::channel('openchat', function ($user){
    // return (int) $user->id === (int) $id;
    return $user;
});

