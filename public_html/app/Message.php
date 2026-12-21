<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['sender_id', 'receiver_id', 'body','attachment','file_type','file_extension'];

    protected $appends = ['is_sent'];

    protected $casts = ['is_sent' => 'boolean', 'is_seen' => 'boolean'];

    public function sender()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function receiver()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function getIsSentAttribute()
    {

        if ($this->sender_id == auth()->id()) {
            return true;
        } else {
            return false;
        }
    }

    public function scopeFetchMessages($query,$senderId, $receiverId)
    {
        return $query->where(function ($query) use ($receiverId, $senderId) {
                $query->where('receiver_id', $receiverId);
                $query->where('sender_id', $senderId);
            })
            ->orWhere(function ($query) use ($receiverId, $senderId) {
                $query->where('receiver_id', $senderId);
                $query->where('sender_id', $receiverId);
            });
    }

    public function updateUnseenMessages(Request $request)
    {
        $senderId = $request->id;
        return self::where('receiver_id', $senderId)
            ->where('is_seen', 0)
        ->get();
    }
    public function getAttachmentAttribute($value)
    {
        if ($value) {
            return asset('storage/chat/'.$value);
        }
    }
    public function sendMessage(Request $request, $data)
    {
        $message = [
            'sender_id' => auth()->id(),
            'receiver_id' => $data['receiver_id'],
            'body' => $data['body'],
        ];
        $file = [];
        if($request->hasFile('file')){
            $file = $request->file('file');
            $name = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            // $extension = $request->file('file')->extension();
            // $name = sha1(date('YmdHis') . str_random(30)) . '.' . $extension;
            // $request->file->storeAs('chat', $name, 'public');
            // \Storage::putFile('chat', $file);
            // $path = 'chat/'.$request->user()->id;
            $request->file('file')->storeAs(
                'chat/', $name, 'public'
            );
            $file = [
                'file_type' => 'file',
                'attachment' =>  $name,
                'file_extension' => $extension
            ];
        }
       
        $new_message = array_merge($message, $file);
        return self::create($new_message);
    }
}
