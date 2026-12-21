<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HsEmployee extends Model
{
    use HasFactory;

    protected $primaryKey = 'emp_id';

    protected $fillable = [
        'emp_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'bank_title',
        'bank_name',
        'acc_num',
        'designation',
        'user_id',
        'attend_machine_id',
        'emp_status',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assetAssignments()
    {
        return $this->hasMany(AssetAssignment::class, 'hs_employee_id', 'emp_id')->orderByDesc('assigned_date')->orderByDesc('id');
    }
}
 