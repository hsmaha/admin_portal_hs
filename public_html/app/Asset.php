<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'asset_code',
        'asset_type',
        'brand',
        'model',
        'serial_number',
        'imei',
        'company_asset_tag',
        'purchase_date',
        'purchase_price',
        'vendor',
        'warranty_expiry',
        'condition',
        'status',
        'accessories',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'accessories' => 'array',
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'purchase_price' => 'decimal:2',
    ];

    public function assignments()
    {
        return $this->hasMany(AssetAssignment::class)->orderByDesc('assigned_date')->orderByDesc('id');
    }

    public function currentAssignment()
    {
        return $this->hasOne(AssetAssignment::class)->whereNull('returned_at')->latestOfMany();
    }

    public function documents()
    {
        return $this->hasMany(AssetDocument::class);
    }

    public function emailLogs()
    {
        return $this->hasMany(AssetEmailLog::class)->latest();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getCurrentHolderAttribute()
    {
        return $this->currentAssignment;
    }
}
