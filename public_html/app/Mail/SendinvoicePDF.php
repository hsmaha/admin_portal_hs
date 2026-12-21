<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class SendinvoicePDF extends Mailable
{
    use Queueable;
    use SerializesModels;
    public $pdf;
    public $enquiry;
    public $token;

    /**
     * Create a new message instance.
     */
    public function __construct($pdf, $enquiry, $token)
    {
        $this->pdf = $pdf;
        $this->enquiry = $enquiry;
        $this->token= $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.send_invoice_pdf')
        ->attachFromStorage($this->pdf,'invoice-'.$this->enquiry->id.'.pdf', [
            'mime' => 'application/pdf',
        ])->subject('One Step Away From Registration | HS Consultants (Pvt) Ltd.');
    }
}
