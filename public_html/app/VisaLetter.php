<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VisaLetter extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'country_id'
];
}