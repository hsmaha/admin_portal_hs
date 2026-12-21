<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizResponse extends Model
{
    use HasFactory;
    
    protected $fillable = [
       'ques_1',
    	'ans_1',
    	'time_taken1',
    	'ques_2',
    	'ans_2',
    	'time_taken2',
    	'ques_3',
    	'ans_3',
    	'time_taken3',
    	'ques_4',
    	'ans_4',
    	'time_taken4',
    	'ques_5',
    	'ans_5',
    	'time_taken5',
    	'ques_6',
    	'ans_6',
    	'time_taken6',
    	'total_time',
    	'token',
    	'user_id',
    	'created_at',
    	'updated_at'
    ];

	public function user()
    {
       return $this->belongsTo(QuizUser::class, 'user_id', 'u_id');
    }
}
