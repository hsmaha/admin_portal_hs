<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnquiryCounselorAssigned extends Notification
{
    use Queueable;
    public $counselor;
    public $enquiry;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($enquiry, $counselor)
    {
        $this->counselor = $counselor;
        $this->enquiry = $enquiry;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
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
        ->mailer('application')
        ->subject('New Lead Assigned')
        // ->from('contact@hsconsultants.net', config('app.name'))
        ->markdown(
            'emails.enquiry_counselor_assigned',
            ['enquiry' => $this->enquiry,'counselor' => $this->counselor],
        );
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
            //
        ];
    }
}
