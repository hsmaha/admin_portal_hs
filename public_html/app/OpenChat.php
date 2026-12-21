<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OpenChat extends Model
{

    protected $fillable = ['message', 'sender_id','type'];
    protected $appends = ['is_sent'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function getIsSentAttribute()
    {
        if ($this->sender_id == auth()->id()) {
            return true;
        } else {
            return false;
        }
    }
}
