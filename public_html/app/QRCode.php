<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QRCode extends Model
{
    protected $fillable = ['link', 'qrcode','branch_id','is_active'];
    protected $table = "qrcodes";

    public $casts = ['is_active' => 'boolean'];

    public function leads()
    {
        return $this->hasMany(\App\Enquiry::class, 'qrcode_id');
    }

    public function branch()
    {
        return $this->belongsTo(\App\Branch::class);
    }
}
