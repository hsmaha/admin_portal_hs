<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssetDocument extends Model
{
    protected $fillable = [
        'asset_id',
        'assignment_id',
        'document_type',
        'file_path',
        'original_filename',
        'uploaded_by',
        'remarks',
    ];

    protected $appends = ['file_url'];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function assignment()
    {
        return $this->belongsTo(AssetAssignment::class, 'assignment_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/'.$this->file_path) : null;
    }
}
