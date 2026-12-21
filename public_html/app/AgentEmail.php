<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AgentEmail extends Model
{
    use HasFactory;
    protected $fillable = [
        'email'
    ];
}
