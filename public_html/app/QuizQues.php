<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQues extends Model
{
    use HasFactory;
    protected $casts = [
        'options' => 'array',
    ];
    protected $fillable = [
       'text',
       'options',
       'correct_answer',
       'created_at',
       'updated_at'
    ];
}
