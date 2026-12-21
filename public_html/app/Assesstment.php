<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Assesstment extends Model
{
    //

    protected $fillable = ['enquiry_id','user_id','country_id','budget','bank_statment','ielts_score','source_of_income'];

    /**
     * Get the user that owns the Assesstment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
