<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnnualLeave extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_leaves',
        'remaining_leaves',	
        'leaves_taken',
        'year',
        'Jan',
        'Feb',
        'Mar',
        'Apr',
        'May',
        'Jun',	
        'Jul',
        'Aug',
        'Sep',
        'Oct',
        'Nov',
        'Dece'
     ];

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }
     public function scopeApplyFilters($query, $request)
    {
        $user = auth()->user();

        // User IDs 14, 18, 23, 75 are Branch Managers; each may view their own
        // leave plus the leave of the employees they manage.
        $branchManagerEmployees = [
            14 => [54, 71, 72],
            18 => [43, 74],
            23 => [49, 73, 82],
            75 => [51, 61, 65, 58,70,77],
        ];

        $query
        ->when($user && !$user->hasPermissionTo('grand_leaves_view'), function ($query) use ($user, $branchManagerEmployees) {
            if (array_key_exists($user->id, $branchManagerEmployees)) {
                $query->whereIn('user_id', array_merge([$user->id], $branchManagerEmployees[$user->id]));
            } else {
                $query->where('user_id', $user->id);
            }
        });
    }
}