<?php

namespace App;

use App\Notifications\AdminPasswordReset;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
class Admin extends Authenticatable implements CanResetPassword
{
    use Notifiable;

    /**
     * Send the password reset notification.
     *
     * @param string $token
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new AdminPasswordReset($token));
    }
}
