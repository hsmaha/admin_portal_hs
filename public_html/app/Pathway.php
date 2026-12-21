<?php
namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pathway extends Model
{
    use HasFactory;
    protected $fillable = [
        'pathway',
        'created_at',
        'updated_at'
    ];
}