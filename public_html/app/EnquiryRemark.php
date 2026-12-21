<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EnquiryRemark extends Model
{
    //

    protected $fillable = ['remarks','remarks_action_id','visa_date','user_id','enquiry_id'];

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function action()
    {
        return $this->belongsTo(\App\RemarksAction::class, 'remarks_action_id');
    }
}
