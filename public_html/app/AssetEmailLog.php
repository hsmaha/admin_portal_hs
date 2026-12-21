<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssetEmailLog extends Model
{
    protected $fillable = [
        'asset_id',
        'assignment_id',
        'employee_email',
        'type',
        'status',
        'sent_at',
        'sent_by',
        'error_message',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function assignment()
    {
        return $this->belongsTo(AssetAssignment::class, 'assignment_id');
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
