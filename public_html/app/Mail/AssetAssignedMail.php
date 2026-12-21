<?php

namespace App\Mail;

use App\Asset;
use App\AssetAssignment;
use App\Services\AssetPolicyPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssetAssignedMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $asset;
    public $assignment;

    public function __construct(Asset $asset, AssetAssignment $assignment)
    {
        $this->asset = $asset;
        $this->assignment = $assignment;
    }

    public function build()
    {
        $pdf = app(AssetPolicyPdfService::class)->generate($this->asset, $this->assignment);

        $email = $this->view('emails.asset_assigned');

        $email->from(config('mail.from.address'), config('app.name'))
            ->subject('Company Asset Assigned - '.$this->asset->asset_code)
            ->attachData($pdf->output(), 'Asset-Policy-'.$this->asset->asset_code.'.pdf', [
                'mime' => 'application/pdf',
            ]);

        return $email;
    }
}
