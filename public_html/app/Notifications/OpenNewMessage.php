<?php

namespace App\Notifications;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OpenNewMessage extends Notification
{
    use Queueable;

    public $message;
    public $type;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($message, $type)
    {
        $this->message = $message;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
return ['database', 'broadcast', 'mail'];

    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
        ->greeting('Hello!')
        ->subject('HS '.$this->type.' New Message')
        ->markdown('emails.hs_talk_notification', ['url' =>url('/admin/dashboard'),'type' => $this->type, 'message' => $this->message]);
                    // ->line('You have received a message on HS Talk')
                    // ->action('Click here to Login', url('/admin/dashboard'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'HS Talk New Message',
            'body' => $this->message,
            'created' => Carbon::now()->toIso8601String(),
        ];
    }

     /**
 * Get the type of the notification being broadcast.
 *
 * @return string
 */
public function broadcastType()
{
    return 'hs.talk.message';
}
}
