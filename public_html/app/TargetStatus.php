<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetStatus extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'created_at','updated_at'];


}
