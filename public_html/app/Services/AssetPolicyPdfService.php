<?php

namespace App\Services;

use App\Asset;
use App\AssetAssignment;
use PDF;

class AssetPolicyPdfService
{
    public function generate(Asset $asset, AssetAssignment $assignment)
    {
        return PDF::loadView('pdf.asset_policy', [
            'asset' => $asset,
            'assignment' => $assignment,
        ]);
    }
}
