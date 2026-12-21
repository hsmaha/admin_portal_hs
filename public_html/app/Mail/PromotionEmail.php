<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PromotionEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $htmlContent;
    public $emailContent;
    public $email_subject;
    public $sender;
    public function __construct($htmlContent,$emailContent,$email_subject,$sender) {
        $this->htmlContent = $htmlContent;
        $this->emailContent = $emailContent;
        $this->email_subject = $email_subject;
        $this->sender = $sender;

    }

    public function build() {
        $subject=$this->email_subject;
        $this->markdown('emails.promotional_emails')
        ->with([
            'htmlContent' => $this->htmlContent,
            'emailContent' => $this->emailContent,

        ]);
        $this->from($this->sender, config('app.name'))
        ->subject($subject);
        // return $this->view('emails.promotional_emails');
                    // ->subject('Your Subject Here');
    }
    // public $content;

    // public function __construct($content)
    // {
    //     $this->content = $content;
    // }
   

    // /**
    //  * Build the message.
    //  *
    //  * @return $this
    //  */
    // public function build()
    // {
    //     return $this->view('emails.promotional_emails')
    //         ->subject('Your Email Subject')
    //         ->html($this->content); // Replace with your dynamic data
    // }
}
