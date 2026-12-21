<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;
// use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;
// use Illuminate\Foundation\Auth\User as Authenticatable;

class Task extends Model
{
    use HasFactory;
    // use Notifiable;
    use HasApiTokens;
    use HasRoles;
    use HasPermissions;

    protected $fillable = [
        'counselor',
        'navigation',
        'task_desc',
        'priority',
        'status'
    ];
}
