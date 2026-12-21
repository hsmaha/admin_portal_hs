<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'heads',
        'region',
        'amount',
        'description',
        'created_at',
        'updated_at',
    ];
}
