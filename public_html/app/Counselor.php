<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Counselor extends Model
{
    public $casts = ['expertise' => 'array'];

    protected $fillable = [
        'name','email','mobile','designation','joining_date','ending_date','years_of_experience','successful_visa','granted_scholarship','about','expertise'
    ];
}
