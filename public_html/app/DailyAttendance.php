<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DailyAttendance extends Model
{
    use HasFactory;

    public $casts = ['is_absent' => 'boolean'];
    protected $fillable = [
        'attendance_machine_id', 'user_id', 'date', 'check_in', 'late',
        'early', 'is_absent', 'day', 'is_holiday', 'name',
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
    // }
    public function scopePunctualUsers($query){

        $query->where('is_absent', 0)
        ->whereRaw('(late = "" OR late IS NULL)')
        ->whereDate('date', '=', date('Y-m-d'));
    }
    public function scopeAbsentUsers($query){

        $query->where('is_absent', 1)->whereDate('date', now());
    }
    public function scopeLateUsers($query){

        $query->whereRaw('late != "" ')->whereDate('date', now());
    }
    public function scopeApplyFilters($query, Request $request)
    {
        $user = auth()->user();
        $query->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('date', '>=', date('Y-m-d', strtotime($request->start_date)));
            $query->whereDate('date', '<=', date('Y-m-d', strtotime($request->end_date)));
        })
        ->when($request->user_id, function ($query, $userId) {
            $query->where('user_id', $userId);
        });
    }
}
