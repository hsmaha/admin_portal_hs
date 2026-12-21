<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaticContent extends Model
{

    public $timestamps = false;

    public $fillable = ['key','value'];
}
