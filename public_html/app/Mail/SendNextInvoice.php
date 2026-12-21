<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class SendNextInvoice extends Mailable
{
    use Queueable;
    use SerializesModels;
    public $pdf;
    public $enquiry;

    /**
     * Create a new message instance.
     */
    public function __construct($pdf, $enquiry)
    {
        $this->pdf = $pdf;
        $this->enquiry = $enquiry;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.send_next_invoice')
        ->attachFromStorage($this->pdf,'invoice-'.$this->enquiry->id.'.pdf', [
            'mime' => 'application/pdf',
        ])->subject('Payment Installment Invoice | HS Consultants (Pvt) Ltd.');
    }
}
