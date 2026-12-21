<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendanceLog extends Model
{
    use HasFactory;

    public $casts = ['is_absent' => 'boolean'];
    protected $fillable = [
        'attendance_machine_id','user_id','date','check_in','check_out','late','penalty','half_days','allow_absent',
        'is_absent','day','is_holiday','holiday','name','work_time','on_duty','off_duty',"clock-in/out_time","allow_late/early", "justify_reason"
    ];

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }
 
    // public function getCheckOutAttribute($value)
    // {
    //     if(!is_null($value)){
    //         return date('h:i:s', strtotime($value));
    //     }
    // }In
    public function scopePunctualUsers($query){

        $query->where('is_absent', 0)
    ->where(function ($subQuery) {
        $subQuery->whereRaw('(late = "" OR late IS NULL)')
                 ->orWhere('allow_late/early', 1);
    })
    ->whereDate('date', '=', date('Y-m-d'));
    }
    public function scopeAbsentUsers($query){ 

        $query->where('is_absent', 1)->whereDate('date', now());
    }
    public function scopeLateUsers($query){

        $query->whereRaw('late != "" ')->where('allow_late/early',0)->whereDate('date', now());
    }

    public function scopeApplyFilters($query, Request $request){

        // $user = auth()->user();
        $query->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('date',  '>=',date('Y-m-d', strtotime($startDate)));
            $query->whereDate('date', '<=', date('Y-m-d', strtotime($request->end_date)));
        })
        ->when($request->user_id, function ($query, $userId) {
            $query->where('user_id', $userId);
        });
        return $query;
    } 
}
 